<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Controllers\TourneeController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
    Flight::route('POST /liste',                      [EtudiantController::class, 'inserer']);
    Flight::route('GET /tournee/nouvelle', [TourneeController::class, 'create']);
    Flight::route('POST /tournee/nouvelle', [TourneeController::class, 'store']);
}, [new AuthMiddleware()]);
