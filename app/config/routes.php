<?php
use App\Controllers\AuthController;
use App\Controllers\TourneeController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', [TourneeController::class, 'create']);
    Flight::route('GET /tournee/nouvelle', [TourneeController::class, 'create']);
    Flight::route('POST /tournee/nouvelle', [TourneeController::class, 'store']);
}, [new AuthMiddleware()]);
