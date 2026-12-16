<?php

use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

// Page 1 : saisie d'une intervention.
Flight::route('GET /', [InterventionController::class, 'create']);
Flight::route('POST /interventions', [InterventionController::class, 'store']);

// Page 2 : liste journalière, bénéfices, pannes et disponibilité.
Flight::route('GET /journalier', [InterventionController::class, 'journalier']);
Flight::route('POST /pannes', [InterventionController::class, 'storePanne']);

// Page 3 : salaires et modification des paramètres.
Flight::route('GET /salaires', [SalaireController::class, 'index']);
Flight::route('POST /salaires/valider', [SalaireController::class, 'valider']);
Flight::route('POST /parametres/taux', [SalaireController::class, 'updateTaux']);
Flight::route('POST /parametres/tracteurs/@id', [SalaireController::class, 'updateMinimum']);