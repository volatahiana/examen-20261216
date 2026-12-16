<?php
use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

Flight::route('GET /', [SalaireController::class, 'index']);
Flight::route('GET /salaires', [SalaireController::class, 'index']);
Flight::route('POST /salaires/valider', [SalaireController::class, 'valider']);
Flight::route('POST /salaires/taux', [SalaireController::class, 'updateTaux']);
Flight::route(
    'POST /salaires/tracteurs/@id:[0-9]+/minimum',
    [SalaireController::class, 'updateMinimum']
);
Flight::route('GET /journalier', [InterventionController::class, 'journalier']);
Flight::route('GET /interventions/nouvelle', [InterventionController::class, 'create']);
Flight::route('POST /interventions', [InterventionController::class, 'store']);
Flight::route('POST /pannes', [InterventionController::class, 'storePanne']);
