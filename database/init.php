<?php

// Crée ou réinitialise la base SQLite : php database/init.php
$databasePath = __DIR__ . '/cooperative.sqlite';
$schemaPath = __DIR__ . '/../sql/01_schema.sql';

if (!file_exists($schemaPath)) {
    fwrite(STDERR, "Script SQL introuvable : {$schemaPath}\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec(file_get_contents($schemaPath));

echo "Base SQLite créée : {$databasePath}\n";