<?php
/**
 * App bootstrap: config, autoload, db, session.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_name('rota_plena');
    session_start();
}

$GLOBALS['config'] = require dirname(__DIR__) . '/config/config.php';

require __DIR__ . '/helpers.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/services/' . $class . '.php',
    ];
    foreach ($paths as $p) {
        if (is_file($p)) { require $p; return; }
    }
});

// Eagerly initialize DB so helpers can use it.
Db::init($GLOBALS['config']['db']);
