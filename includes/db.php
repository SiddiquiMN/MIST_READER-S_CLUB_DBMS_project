<?php
/**
 * Database connection helper using PDO + SQLite.
 * Automatically initializes schema and seed data on first run.
 */

function mrc_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbPath = getenv('MRC_DB_PATH') ?: __DIR__ . '/../database/mrc.sqlite';
    $dbDir = dirname($dbPath);
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    $exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='AdminInfo'")->fetchColumn();
    if (!$exists) {
        $initSql = file_get_contents(__DIR__ . '/../database/init.sql');
        if ($initSql === false) {
            throw new RuntimeException('Could not read database/init.sql');
        }
        $pdo->exec($initSql);
    }

    return $pdo;
}

function mrc_h(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
