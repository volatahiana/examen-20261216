<?php
// Initialise la base de la coopérative : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS etudiant');

$schema = file_get_contents(__DIR__ . '/../sql/01_schema.sql');
if ($schema === false) {
    throw new RuntimeException('Impossible de lire sql/01_schema.sql');
}

$pdo->exec($schema);
echo "Base de la coopérative créée : database/app.sqlite\n";
