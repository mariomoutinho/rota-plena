<?php
/**
 * Rota Plena - front controller.
 *
 * For PHP built-in server: `php -S 0.0.0.0:8000 -t public public/index.php`
 * For shared hosting: point document root to /public.
 */

// PHP built-in server: if a real file is requested (assets, login.php,
// logout.php), return false so the server serves it directly instead of
// routing through this front controller (which would double-bootstrap).
if (PHP_SAPI === 'cli-server') {
    $requested = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($requested !== '/' && $requested !== '/index.php' && is_file(__DIR__ . $requested)) {
        return false;
    }
}

require __DIR__ . '/../src/bootstrap.php';

// First-run guard: if DB is offline, render a setup screen instead of crashing.
if (!Db::ok()) {
    require __DIR__ . '/../src/views/setup_required.php';
    exit;
}

Auth::require();

Router::dispatch();
