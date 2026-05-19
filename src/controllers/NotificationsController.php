<?php
class NotificationsController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $logs = Db::all('SELECT * FROM notification_logs WHERE user_id=? ORDER BY created_at DESC LIMIT 100', [$uid]);
        $settings = Db::one('SELECT * FROM notification_settings WHERE user_id=?', [$uid]);
        $cfg = $GLOBALS['config']['whatsapp'];
        $pageTitle = 'Notificações';
        $contentView = __DIR__ . '/../views/notifications.php';
        require __DIR__ . '/../views/layout.php';
    }
}
