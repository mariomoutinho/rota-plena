<?php
/**
 * install.php — sets up the database from scratch.
 *
 * Detects DB_DRIVER from config and runs the appropriate schema + seed files,
 * then replaces the admin password placeholder with a real password_hash().
 *
 * Usage:
 *   php database/install.php
 */

$cfg = require __DIR__ . '/../config/config.php';
$driver = $cfg['db']['driver'] ?? 'sqlite';

function run_sql_file(PDO $pdo, string $path): void {
    echo "→ Executando " . basename($path) . "...\n";
    $sql = file_get_contents($path);
    if ($sql === false) throw new RuntimeException("Cannot read $path");
    // PDO::exec runs the whole script in SQLite; in MySQL we split by ';'
    // because PDO_mysql can only run one statement per exec call.
    if (str_starts_with($pdo->getAttribute(PDO::ATTR_DRIVER_NAME), 'sqlite')) {
        $pdo->exec($sql);
        return;
    }
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $stmt) {
        if ($stmt === '') continue;
        $pdo->exec($stmt . ';');
    }
}

if ($driver === 'sqlite') {
    $path = $cfg['db']['path'];
    if ($path[0] !== '/') $path = $cfg['app']['root'] . '/' . ltrim($path, '/');
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    if (file_exists($path)) {
        echo "→ Removendo banco SQLite existente: $path\n";
        unlink($path);
    }
    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');

    run_sql_file($pdo, __DIR__ . '/schema-sqlite.sql');
    run_sql_file($pdo, __DIR__ . '/seed-sqlite.sql');

    $hash = password_hash($cfg['admin']['pass'], PASSWORD_DEFAULT);
    $st = $pdo->prepare('UPDATE users SET password_hash = ?, email = ?, name = ? WHERE email = ?');
    $st->execute([$hash, $cfg['admin']['email'], $cfg['admin']['name'], 'aline@rotaplena.local']);

    echo "\n✓ Instalação concluída (SQLite).\n";
    echo "  Arquivo do banco: $path\n";
} else {
    $host = $cfg['db']['host']; $port = $cfg['db']['port'];
    $user = $cfg['db']['user']; $pass = $cfg['db']['pass'];

    echo "→ Conectando ao MySQL em {$host}:{$port}...\n";
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    run_sql_file($pdo, __DIR__ . '/schema.sql');
    run_sql_file($pdo, __DIR__ . '/seed.sql');

    $pdo->exec("USE `{$cfg['db']['name']}`");
    $hash = password_hash($cfg['admin']['pass'], PASSWORD_DEFAULT);
    $st = $pdo->prepare('UPDATE users SET password_hash = ?, email = ?, name = ? WHERE email = ?');
    $st->execute([$hash, $cfg['admin']['email'], $cfg['admin']['name'], 'aline@rotaplena.local']);

    echo "\n✓ Instalação concluída (MySQL).\n";
    echo "  Banco: {$cfg['db']['name']}\n";
}

echo "  Login: {$cfg['admin']['email']}\n";
echo "  Senha: {$cfg['admin']['pass']}\n";
echo "\nAcesse /login.php para entrar.\n";
