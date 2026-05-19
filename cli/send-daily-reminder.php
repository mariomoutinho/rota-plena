<?php
/**
 * Rota Plena — daily WhatsApp reminder.
 *
 * Sends a daily summary of today's tasks to the configured WhatsApp recipient.
 * Works in simulated mode by default; switch to live by setting WHATSAPP_MODE=live
 * and providing PHONE_NUMBER_ID + ACCESS_TOKEN in .env.
 *
 * Cron example (run every day at 07:30 America/Recife):
 *   30 7 * * * /usr/bin/php /var/www/aline/cli/send-daily-reminder.php >> /var/www/aline/logs/cron.log 2>&1
 *
 * For per-user scheduling on shared hosting (Hostinger):
 *   * * * * * /usr/bin/php /home/USER/public_html/cli/send-daily-reminder.php --respect-time
 *   (the --respect-time flag only fires when the current time matches each user's
 *    daily_reminder_time, allowing per-user delivery time without extra crons.)
 */

if (PHP_SAPI !== 'cli') {
    echo "This script must be run from CLI.\n";
    exit(1);
}

require __DIR__ . '/../src/bootstrap.php';

$respectTime = in_array('--respect-time', $argv ?? [], true);

if (!Db::ok()) {
    fwrite(STDERR, "DB not connected. Check .env / database/install.php.\n");
    exit(2);
}

$users = Db::all('SELECT u.id, u.name, ns.daily_reminder_time, ns.daily_enabled
                    FROM users u
                    LEFT JOIN notification_settings ns ON ns.user_id = u.id');

$service = new WhatsappService();
$nowHHMM = (new DateTimeImmutable('now'))->format('H:i');

$sent = 0; $skipped = 0;

foreach ($users as $u) {
    if (empty($u['daily_enabled'])) { $skipped++; continue; }

    if ($respectTime) {
        $t = substr($u['daily_reminder_time'] ?? '07:30:00', 0, 5);
        if ($t !== $nowHHMM) { $skipped++; continue; }
    }

    $res = $service->sendDailySummary((int)$u['id']);
    $tag = $res['ok'] ? 'OK' : 'FAIL';
    echo "[$tag] user {$u['id']} ({$u['name']}) · " . ($res['mode'] ?? '?') . ' · ' . ($res['message'] ?? '') . "\n";
    if ($res['ok']) $sent++;
}

echo "Done. sent=$sent skipped=$skipped\n";
