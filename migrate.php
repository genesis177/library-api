<?php

declare(strict_types=1);

/**
 * Migration runner.
 * Run: php migrate.php
 */
define('BASE_PATH', __DIR__);

$config = require __DIR__.'/config/database.php';

$dsn = sprintf(
    'mysql:host=%s;port=%s;charset=utf8mb4',
    $config['host'],
    $config['port']
);

try {
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    echo "Connected to MySQL.\n";

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['dbname']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `{$config['dbname']}` ready.\n";

    $pdo->exec("USE `{$config['dbname']}`");

    $migrationsDir = __DIR__.'/database/migrations';
    $files = glob($migrationsDir.'/*.sql');
    sort($files);

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL UNIQUE,
            executed_at DATETIME DEFAULT NOW()
        )
    ');

    foreach ($files as $file) {
        $filename = basename($file);

        $stmt = $pdo->prepare('SELECT id FROM migrations WHERE filename = ?');
        $stmt->execute([$filename]);

        if ($stmt->fetch()) {
            echo "Skip (already applied): {$filename}\n";

            continue;
        }

        $sql = file_get_contents($file);
        $pdo->exec($sql);

        $stmt = $pdo->prepare('INSERT INTO migrations (filename) VALUES (?)');
        $stmt->execute([$filename]);

        echo "Applied: {$filename}\n";
    }

    echo "\nAll migrations completed successfully!\n";
} catch (PDOException $e) {
    echo 'Migration failed: '.$e->getMessage()."\n";
    exit(1);
}
