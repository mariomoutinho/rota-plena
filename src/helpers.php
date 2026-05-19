<?php
/**
 * Global helpers.
 */

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string {
    return '/' . ltrim($path, '/');
}

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool {
    $req = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($req) && hash_equals($_SESSION['_csrf'] ?? '', $req);
}

function flash(string $type, string $message): void {
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $message];
}

function flash_get(): array {
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function today(): string { return (new DateTimeImmutable('today'))->format('Y-m-d'); }
function now_ts(): string { return (new DateTimeImmutable('now'))->format('Y-m-d H:i:s'); }

function active_route(string $route): string {
    $current = $_GET['r'] ?? 'dashboard';
    return $current === $route ? ' active' : '';
}

function fmt_date_br(?string $isoDate): string {
    if (!$isoDate) return '—';
    try {
        return (new DateTimeImmutable($isoDate))->format('d/m/Y');
    } catch (Throwable) { return '—'; }
}

function pretty_weekday(?string $isoDate): string {
    if (!$isoDate) return '';
    $weekdays = [
        'Sunday'=>'Domingo','Monday'=>'Segunda','Tuesday'=>'Terça',
        'Wednesday'=>'Quarta','Thursday'=>'Quinta','Friday'=>'Sexta','Saturday'=>'Sábado',
    ];
    try {
        return $weekdays[(new DateTimeImmutable($isoDate))->format('l')] ?? '';
    } catch (Throwable) { return ''; }
}

function priority_label(string $p): string {
    return match ($p) {
        'urgent'    => 'Urgente',
        'high'      => 'Alta',
        'medium'    => 'Média',
        'low'       => 'Baixa',
        'waiting'   => 'Aguardando',
        default     => $p,
    };
}

function status_label(string $s): string {
    return match ($s) {
        'pending'     => 'Pendente',
        'in_progress' => 'Em execução',
        'done'        => 'Concluído',
        'skipped'     => 'Pulada',
        'late'        => 'Atrasada',
        default       => $s,
    };
}

function is_late(array $task): bool {
    if (($task['status'] ?? '') === 'done') return false;
    if (empty($task['due_date'])) return false;
    return $task['due_date'] < today();
}

function greeting(): string {
    $h = (int)(new DateTimeImmutable('now'))->format('H');
    if ($h < 12) return 'Bom dia';
    if ($h < 18) return 'Boa tarde';
    return 'Boa noite';
}

function motivational(): string {
    $arr = [
        'Cada tarefa concluída encurta a distância entre você e a vaga certa.',
        'Você não está apenas planejando sua transição — está construindo ela.',
        'Constância vence pressa. O plano está em movimento.',
        'Hoje é dia de avançar na Rota Plena.',
        'O LinkedIn responde a quem aparece com consistência.',
        'Estratégia em execução vale mais que estratégia perfeita.',
    ];
    return $arr[array_rand($arr)];
}

function activity_log(string $type, string $message, ?int $refId = null, ?string $refTable = null): void {
    if (!Auth::check()) return;
    Db::run(
        'INSERT INTO activity_log (user_id, kind, message, ref_table, ref_id, created_at)
         VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)',
        [Auth::id(), $type, $message, $refTable, $refId]
    );
}

/**
 * Portable ORDER-BY expression that mimics MySQL FIELD() for our priority enum.
 * Works in both SQLite and MySQL.
 */
function priority_order_sql(string $col = 't.priority'): string {
    return "(CASE $col WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END)";
}

/**
 * Add N days to a Y-m-d date. Used to replace MySQL DATE_ADD(d, INTERVAL N DAY)
 * with a bind parameter, working portably across drivers.
 */
function date_add_days(string $isoDate, int $days): string {
    return (new DateTimeImmutable($isoDate))->modify(($days >= 0 ? '+' : '') . $days . ' days')->format('Y-m-d');
}
