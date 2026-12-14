<?php

use App\Http\Controllers\Api\RecordController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Todas as rotas ficam sob o prefixo /api (ex.: GET /api/equipments)
Route::name('api.')->group(function () {

    // Obter um token (para o Postman): POST /api/login
    Route::post('/login', function (Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciais inválidas.'], 401);
        }

        return response()->json(['token' => $user->createToken('api')->plainTextToken]);
    });

    // ---------- Visitante: consultar equipamentos ----------
    Route::apiResource('equipments', EquipmentController::class)->only(['index', 'show']);

    // ---------- Cliente (e administrador): middleware auth ----------
    Route::middleware('auth:sanctum')->group(function () {

        // Cliente: criar e listar as suas reservas
        Route::apiResource('reservations', ReservationController::class)->only(['index', 'store']);

        // Gate com model binding (secção 7 da ficha): só o dono ou o administrador
        Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])
            ->middleware('can:view-reservation,reservation')
            ->name('reservations.show');

        // Cliente: consultar os seus records (o Gate é verificado no controlador)
        Route::apiResource('records', RecordController::class)->only(['index', 'show']);

        // ---------- Só administrador: Gate manage-platform ----------
        Route::middleware('can:manage-platform')->group(function () {
            Route::apiResource('equipments', EquipmentController::class)->except(['index', 'show']);
            Route::apiResource('reservations', ReservationController::class)->only(['update', 'destroy']);
            Route::apiResource('records', RecordController::class)->except(['index', 'show']);
            Route::apiResource('users', UserController::class);
        });
    });
});
