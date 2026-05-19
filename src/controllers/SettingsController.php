<?php
class SettingsController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $settings = Db::one('SELECT * FROM notification_settings WHERE user_id=?', [$uid]);
        if (!$settings) {
            Db::run("INSERT INTO notification_settings (user_id) VALUES (?)", [$uid]);
            $settings = Db::one('SELECT * FROM notification_settings WHERE user_id=?', [$uid]);
        }
        $pageTitle = 'Configurações';
        $contentView = __DIR__ . '/../views/settings.php';
        require __DIR__ . '/../views/layout.php';
    }
}
