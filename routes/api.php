<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::prefix('clientes')->group(function () {
    Route::get('/', [ClienteController::class, 'index']);          // GET /api/clientes
    Route::post('/', [ClienteController::class, 'store']);         // POST /api/clientes
    Route::get('/{id}', [ClienteController::class, 'show']);       // GET /api/clientes/{id}
    Route::put('/{id}', [ClienteController::class, 'update']);     // PUT /api/clientes/{id}
    Route::delete('/{id}', [ClienteController::class, 'destroy']); // DELETE /api/clientes/{id}
    Route::post('/{id}/restore', [ClienteController::class, 'restore']);       // POST /api/clientes/{id}/restore
    Route::delete('/{id}/force', [ClienteController::class, 'forceDelete']);   // DELETE /api/clientes/{id}/force
});