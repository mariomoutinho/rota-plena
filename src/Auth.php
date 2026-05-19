<?php

class Auth {
    public static function attempt(string $email, string $password): bool {
        $user = Db::one('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
        if (!$user) return false;
        if (!password_verify($password, $user['password_hash'])) return false;
        $_SESSION['user_id']    = (int) $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        Db::run('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?', [$user['id']]);
        return true;
    }

    public static function check(): bool {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): int {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    public static function user(): ?array {
        if (!self::check()) return null;
        return Db::one('SELECT * FROM users WHERE id = ?', [self::id()]);
    }

    public static function require(): void {
        if (!self::check()) {
            header('Location: /login.php');
            exit;
        }
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
