<?php

use flight\Engine;

/** @var array $config */
/** @var Engine $app */

$app->register('db', PDO::class, [
    $config['db_dsn'],
], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

$app->set('flight.views.path', __DIR__ . '/../views');