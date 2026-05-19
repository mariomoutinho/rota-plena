<?php

class Db {
    private static ?PDO $pdo = null;

    public static function init(array $cfg): void {
        try {
            if (($cfg['driver'] ?? 'sqlite') === 'sqlite') {
                $path = $cfg['path'];
                if ($path && $path[0] !== '/') {
                    $path = $GLOBALS['config']['app']['root'] . '/' . ltrim($path, '/');
                }
                $dir = dirname($path);
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
                self::$pdo = new PDO('sqlite:' . $path, null, null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
                self::$pdo->exec('PRAGMA foreign_keys = ON');
                self::$pdo->exec('PRAGMA journal_mode = WAL');
            } else {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                    $cfg['host'], $cfg['port'], $cfg['name']
                );
                self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            }
            // Sanity probe: do we have the users table?
            try {
                self::$pdo->query('SELECT 1 FROM users LIMIT 1');
            } catch (PDOException $probe) {
                $GLOBALS['db_error'] = 'Banco conectado mas vazio: rode `php database/install.php`.';
                self::$pdo = null;
            }
        } catch (PDOException $e) {
            self::$pdo = null;
            $GLOBALS['db_error'] = $e->getMessage();
        }
    }

    public static function driver(): string {
        return $GLOBALS['config']['db']['driver'] ?? 'sqlite';
    }

    public static function pdo(): PDO {
        if (!self::$pdo) {
            throw new RuntimeException('Banco de dados não conectado. Verifique config/.env e importe database/schema.sql + seed.sql.');
        }
        return self::$pdo;
    }

    public static function ok(): bool { return self::$pdo !== null; }

    public static function all(string $sql, array $params = []): array {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        $row = $st->fetch();
        return $row === false ? null : $row;
    }

    public static function val(string $sql, array $params = []) {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        $v = $st->fetchColumn();
        return $v === false ? null : $v;
    }

    public static function run(string $sql, array $params = []): int {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }

    public static function insert(string $sql, array $params = []): int {
        self::run($sql, $params);
        return (int) self::pdo()->lastInsertId();
    }
}
