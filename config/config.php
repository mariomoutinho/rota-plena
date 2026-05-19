<?php
/**
 * Loads environment variables from .env (if present) and returns app config.
 */

function load_dotenv(string $path): void {
    if (!is_readable($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $trim = trim($line);
        if ($trim === '' || $trim[0] === '#') continue;
        if (!str_contains($trim, '=')) continue;
        [$name, $value] = explode('=', $trim, 2);
        $name = trim($name);
        $value = trim($value);
        if ((str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }
        if (getenv($name) === false) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

$rootDir = dirname(__DIR__);
load_dotenv($rootDir . '/.env');
load_dotenv($rootDir . '/.env.example'); // fallback for first-run

function env(string $key, $default = null) {
    $v = getenv($key);
    if ($v === false || $v === '') return $default;
    return $v;
}

date_default_timezone_set(env('APP_TIMEZONE', 'America/Recife'));

return [
    'app' => [
        'name'     => env('APP_NAME', 'Rota Plena'),
        'env'      => env('APP_ENV', 'local'),
        'url'      => env('APP_URL', 'http://localhost:8000'),
        'timezone' => env('APP_TIMEZONE', 'America/Recife'),
        'root'     => $rootDir,
    ],
    'db' => [
        'driver' => strtolower(env('DB_DRIVER', 'sqlite')),
        'path'   => env('DB_PATH', 'database/rota_plena.sqlite'),
        'host'   => env('DB_HOST', '127.0.0.1'),
        'port'   => (int) env('DB_PORT', 3306),
        'name'   => env('DB_NAME', 'rota_plena'),
        'user'   => env('DB_USER', 'root'),
        'pass'   => env('DB_PASSWORD', ''),
    ],
    'admin' => [
        'name'  => env('ADMIN_NAME', 'Aline Rosendo'),
        'email' => env('ADMIN_EMAIL', 'aline@rotaplena.local'),
        'pass'  => env('ADMIN_PASSWORD', 'rota-plena-2026'),
    ],
    'whatsapp' => [
        'mode'           => env('WHATSAPP_MODE', 'simulated'),
        'phone_id'       => env('WHATSAPP_PHONE_NUMBER_ID', ''),
        'access_token'   => env('WHATSAPP_ACCESS_TOKEN', ''),
        'template_name'  => env('WHATSAPP_TEMPLATE_NAME', 'rota_plena_daily'),
        'template_lang'  => env('WHATSAPP_TEMPLATE_LANGUAGE', 'pt_BR'),
        'recipient'      => env('WHATSAPP_DEFAULT_RECIPIENT', '+5581992579809'),
        'reminder_time'  => env('DAILY_REMINDER_TIME', '07:30'),
    ],
];
