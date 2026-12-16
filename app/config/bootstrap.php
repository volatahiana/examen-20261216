<?php

$ds = DIRECTORY_SEPARATOR;

require __DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php';

if (!file_exists(__DIR__ . $ds . 'config.php')) {
    Flight::halt(500, 'Fichier config.php introuvable dans app/config.');
}

$config = require __DIR__ . $ds . 'config.php';
$app = Flight::app();

$app->set('flight.debug', true);

date_default_timezone_set('Indian/Antananarivo');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($value): string
{
    return number_format((float) $value, 0, ',', ' ') . ' Ar';
}

function numberFr($value): string
{
    return number_format((float) $value, 2, ',', ' ');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

require __DIR__ . $ds . 'services.php';
require __DIR__ . $ds . 'routes.php';

$app->start();