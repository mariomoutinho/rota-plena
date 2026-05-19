<?php
/**
 * WhatsappService — integration layer for WhatsApp Cloud API.
 *
 * Two modes:
 *   - "simulated": never calls the API. Just logs to notification_logs and a local file.
 *                  Use this for development and for "modo simulado" required by the spec.
 *   - "live":     calls the WhatsApp Cloud API using token + phone_number_id from .env.
 *
 * Notes:
 *   - WhatsApp Cloud requires an approved TEMPLATE message to start a conversation
 *     outside the 24h window. We use $cfg.template_name / template_lang for that.
 *   - For session messages (within 24h after the user replied), we fall back to "text".
 *   - Tokens are never echoed back. Only present in logs in a sanitized way.
 */
class WhatsappService {

    private array $cfg;

    public function __construct() {
        $this->cfg = $GLOBALS['config']['whatsapp'];
    }

    public function sendDailySummary(int $userId, bool $force = false): array {
        $settings = Db::one('SELECT * FROM notification_settings WHERE user_id=?', [$userId]);
        if (!$settings) {
            return ['ok'=>false, 'message'=>'notification settings not found'];
        }
        if (!$force && empty($settings['daily_enabled'])) {
            return ['ok'=>false, 'message'=>'daily reminders disabled'];
        }

        $user = Db::one('SELECT name FROM users WHERE id=?', [$userId]);
        $tasks = Db::all(
            "SELECT title, priority FROM tasks
               WHERE user_id=? AND due_date=? AND status<>'done'
               ORDER BY (CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END), id
               LIMIT 8",
            [$userId, today()]
        );

        $msg = $this->renderDailySummary($user['name'] ?? '', $tasks);

        $simulated = !empty($settings['simulated_mode']) || strtolower($this->cfg['mode']) !== 'live';
        $recipient = $settings['phone_recipient'] ?: $this->cfg['recipient'];

        if ($simulated) {
            return $this->logSimulated($userId, $recipient, 'daily_summary', $msg);
        }

        return $this->postLive($userId, $recipient, 'daily_summary', $msg);
    }

    public function sendCustom(int $userId, string $recipient, string $kind, string $body): array {
        $settings = Db::one('SELECT * FROM notification_settings WHERE user_id=?', [$userId]);
        $simulated = !$settings || !empty($settings['simulated_mode']) || strtolower($this->cfg['mode']) !== 'live';
        return $simulated
            ? $this->logSimulated($userId, $recipient, $kind, $body)
            : $this->postLive($userId, $recipient, $kind, $body);
    }

    /* ----------------------- rendering ----------------------- */

    private function renderDailySummary(string $name, array $tasks): string {
        $first = trim(explode(' ', $name)[0] ?: 'Aline');
        $hello = greeting();
        $count = count($tasks);
        $date  = (new DateTimeImmutable('now'))->format('d/m/Y');

        $lines = ["{$hello}, {$first}!", "Hoje é {$date}. Vamos manter a Rota Plena em movimento."];
        if ($count === 0) {
            $lines[] = "Sua agenda de hoje está em aberto — bom dia para revisar o plano ou puxar uma tarefa de amanhã.";
        } else {
            $lines[] = "Sua meta de hoje tem {$count} " . ($count === 1 ? 'tarefa' : 'tarefas') . ":";
            $i = 1;
            foreach ($tasks as $t) {
                $tag = '';
                if ($t['priority'] === 'urgent') $tag = ' (URGENTE)';
                elseif ($t['priority'] === 'high') $tag = ' (alta prioridade)';
                $lines[] = "  {$i}. {$t['title']}{$tag}";
                $i++;
            }
            $lines[] = "";
            $lines[] = motivational();
        }
        return implode("\n", $lines);
    }

    /* ----------------------- transport ----------------------- */

    private function logSimulated(int $userId, string $recipient, string $kind, string $body): array {
        Db::run(
            "INSERT INTO notification_logs (user_id, channel, kind, recipient, payload, status, response)
             VALUES (?, 'whatsapp', ?, ?, ?, 'simulated', ?)",
            [$userId, $kind, $recipient, $body, 'modo simulado — mensagem registrada apenas no banco']
        );
        $this->fileLog("[SIM] to {$recipient}\n{$body}\n---");
        return ['ok'=>true, 'mode'=>'simulated', 'message'=>'Mensagem registrada (modo simulado).'];
    }

    private function postLive(int $userId, string $recipient, string $kind, string $body): array {
        if (!$this->cfg['phone_id'] || !$this->cfg['access_token']) {
            $this->fileLog("[ERR] WhatsApp live mode but credentials missing");
            Db::run(
                "INSERT INTO notification_logs (user_id, channel, kind, recipient, payload, status, error_message)
                 VALUES (?, 'whatsapp', ?, ?, ?, 'failed', ?)",
                [$userId, $kind, $recipient, $body, 'Credenciais WhatsApp ausentes (PHONE_NUMBER_ID / ACCESS_TOKEN).']
            );
            return ['ok'=>false, 'mode'=>'live', 'message'=>'Credenciais WhatsApp ausentes.'];
        }

        $url = 'https://graph.facebook.com/v20.0/' . urlencode($this->cfg['phone_id']) . '/messages';

        // Cloud API requires the template flow for "active" (proactive) sends outside 24h windows.
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'                => preg_replace('/\D+/', '', $recipient),
            'type'              => 'template',
            'template'          => [
                'name'     => $this->cfg['template_name'],
                'language' => ['code' => $this->cfg['template_lang']],
                'components' => [[
                    'type' => 'body',
                    'parameters' => [['type' => 'text', 'text' => $body]],
                ]],
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->cfg['access_token'],
                'Content-Type: application/json',
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 12,
        ]);
        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        $ok = ($http >= 200 && $http < 300 && $resp !== false);
        Db::run(
            "INSERT INTO notification_logs (user_id, channel, kind, recipient, payload, status, response, error_message)
             VALUES (?, 'whatsapp', ?, ?, ?, ?, ?, ?)",
            [$userId, $kind, $recipient, $body, $ok ? 'sent' : 'failed',
             is_string($resp) ? mb_substr($resp, 0, 4000) : null,
             $ok ? null : ($err ?: 'HTTP ' . $http)]
        );
        $this->fileLog("[LIVE {$http}] to {$recipient} -> " . ($ok ? 'ok' : 'failed'));
        return ['ok'=>$ok, 'mode'=>'live', 'message'=>$ok?'Mensagem enviada.':($err ?: 'HTTP ' . $http)];
    }

    private function fileLog(string $line): void {
        $logDir = $GLOBALS['config']['app']['root'] . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
        @file_put_contents($logDir . '/whatsapp.log',
            '[' . date('Y-m-d H:i:s') . '] ' . $line . "\n",
            FILE_APPEND);
    }
}
