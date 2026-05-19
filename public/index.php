<?php
/**
 * Rota Plena - front controller.
 *
 * For PHP built-in server: `php -S 0.0.0.0:8000 -t public public/index.php`
 * For shared hosting: point document root to /public.
 */

require __DIR__ . '/../src/bootstrap.php';

// First-run guard: if DB is offline, render a setup screen instead of crashing.
if (!Db::ok()) {
    require __DIR__ . '/../src/views/setup_required.php';
    exit;
}

// Login screen is its own file.
if (basename($_SERVER['SCRIPT_NAME']) === 'login.php') {
    return;
}

Auth::require();

Router::dispatch();
