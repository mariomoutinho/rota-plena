<?php
/**
 * migrate.php — incremental, idempotent migration runner.
 *
 * Runs every PHP file in database/migrations/ in alphabetical order, exactly
 * once. Already-applied migrations are recorded in the schema_migrations
 * table and skipped on subsequent runs.
 *
 * Each migration file returns a callable: function(PDO $pdo): void.
 * It MUST be non-destructive — never DROP, TRUNCATE or DELETE production data.
 *
 * Usage:
 *   php database/migrate.php          # apply pending migrations
 *   php database/migrate.php --list   # list status without running anything
 *   php database/migrate.php --dry    # show what would run, but don't run
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Run me from the CLI.\n");
    exit(1);
}

require __DIR__ . '/../src/bootstrap.php';

if (!Db::ok()) {
    fwrite(STDERR, "DB connection failed. Check config/.env.\n");
    exit(2);
}

$pdo = Db::pdo();
$pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
    name   TEXT PRIMARY KEY,
    run_at TEXT NOT NULL DEFAULT (datetime('now'))
)");

$argv = $_SERVER['argv'] ?? [];
$listOnly = in_array('--list', $argv, true);
$dryRun   = in_array('--dry',  $argv, true);

$dir = __DIR__ . '/migrations';
$files = glob($dir . '/*.php') ?: [];
sort($files);

$applied = [];
foreach ($pdo->query('SELECT name FROM schema_migrations ORDER BY name') as $row) {
    $applied[$row['name']] = true;
}

echo "→ Migrações disponíveis: " . count($files) . "\n";
echo "→ Já aplicadas: " . count($applied) . "\n\n";

$ran = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (isset($applied[$name])) {
        echo "  [SKIP]  $name (já aplicada)\n";
        continue;
    }
    if ($listOnly) {
        echo "  [TODO]  $name\n";
        continue;
    }
    if ($dryRun) {
        echo "  [DRY ]  $name (rodaria agora)\n";
        continue;
    }
    echo "  [RUN ]  $name ... ";
    $fn = require $file;
    if (!is_callable($fn)) {
        echo "FAIL (a migration deve retornar callable)\n";
        exit(3);
    }
    $pdo->beginTransaction();
    try {
        $fn($pdo);
        $pdo->prepare('INSERT INTO schema_migrations (name) VALUES (?)')->execute([$name]);
        $pdo->commit();
        echo "OK\n";
        $ran++;
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo "FAIL\n";
        echo "    " . $e->getMessage() . "\n";
        exit(4);
    }
}

echo "\n✓ Concluído. Aplicadas nesta execução: $ran\n";
