<?php
use App\Controllers\TourneeController;

Flight::route('GET /', [TourneeController::class, 'create']);
Flight::route('GET /tournee/nouvelle', [TourneeController::class, 'create']);
Flight::route('POST /tournee/nouvelle', [TourneeController::class, 'store']);
Flight::route('GET /tournees/journalieres', [TourneeController::class, 'dailyReport']);
Flight::route('GET /benefices/motos', [TourneeController::class, 'profitByMoto']);
