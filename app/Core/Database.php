<?php

namespace App\Core;

use PDO;
use PDOException;
use Exception;

class Database
{
    private static ?PDO $instance = null;
    private static ?string $driver = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            $defaultDriver = $config['default'] ?? 'sqlite';

            try {
                if ($defaultDriver === 'mysql') {
                    $c = $config['connections']['mysql'];
                    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $c['host'], $c['port'], $c['database'], $c['charset']);
                    self::$instance = new PDO($dsn, $c['username'], $c['password'], $c['options']);
                    self::$driver = 'mysql';
                } else {
                    $c = $config['connections']['sqlite'];
                    $dbPath = $c['database'];
                    $dbDir = dirname($dbPath);
                    if (!is_dir($dbDir)) {
                        mkdir($dbDir, 0777, true);
                    }
                    $dsn = 'sqlite:' . $dbPath;
                    self::$instance = new PDO($dsn, null, null, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                    self::$instance->exec('PRAGMA foreign_keys = ON;');
                    self::$driver = 'sqlite';
                }
            } catch (PDOException $e) {
                // If MySQL fails, fallback to SQLite automatically so system is always functional
                if ($defaultDriver === 'mysql') {
                    $c = $config['connections']['sqlite'];
                    $dbPath = $c['database'];
                    $dbDir = dirname($dbPath);
                    if (!is_dir($dbDir)) {
                        mkdir($dbDir, 0777, true);
                    }
                    $dsn = 'sqlite:' . $dbPath;
                    self::$instance = new PDO($dsn, null, null, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                    self::$instance->exec('PRAGMA foreign_keys = ON;');
                    self::$driver = 'sqlite';
                } else {
                    throw new Exception("Database Connection Error: " . $e->getMessage());
                }
            }
        }

        return self::$instance;
    }

    public static function getDriver(): string
    {
        if (self::$driver === null) {
            self::getInstance();
        }
        return self::$driver ?? 'sqlite';
    }

    public static function query(string $sql, array $params = []): array
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function execute(string $sql, array $params = []): bool
    {
        $stmt = self::getInstance()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }

    public static function beginTransaction(): bool
    {
        return self::getInstance()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::getInstance()->commit();
    }

    public static function rollBack(): bool
    {
        return self::getInstance()->rollBack();
    }
}
