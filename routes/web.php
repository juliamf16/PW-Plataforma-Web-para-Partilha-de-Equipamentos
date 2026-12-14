<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/equipments', function () {
    return view('equipments');
});


Route::get('/how-it-works', function () {
    return view('how-it-works');
});


Route::get('/dashboard-general', function () {
    return view('dashboard-general');
});

Route::get('/about', function () {});

//Rotas CRUD
Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
Route::get('/users{id}', [\App\Http\Controllers\UserController::class, 'show']);
Route::post('/users', [\App\Http\Controllers\UserController::class, 'store']);
Route::put('/users{id}', [\App\Http\Controllers\UserController::class, 'update']);
Route::delete('/users{id}', [\App\Http\Controllers\UserController::class, 'destroy']);

Route::get('/equipments', [EquipmentController::class, 'index']);
Route::get('/equipments{id}', [EquipmentController::class, 'show']);
Route::post('/equipments', [EquipmentController::class, 'store']);
Route::put('/equipments{id}', [EquipmentController::class, 'update']);
Route::delete('/equipments{id}', [EquipmentController::class, 'destroy']);

Route::get('/reservations', [ReservationController::class, 'index']);
Route::get('/reservations{id}', [ReservationController::class, 'show']);
Route::post('/reservations', [ReservationController::class, 'store']);
Route::put('/reservations{id}', [ReservationController::class, 'update']);
Route::delete('/reservations{id}', [ReservationController::class, 'destroy']);

Route::get('/records', [\App\Http\Controllers\RecordController::class, 'index']);
Route::get('/records{id}', [\App\Http\Controllers\RecordController::class, 'show']);
Route::post('/records', [\App\Http\Controllers\RecordController::class, 'store']);
Route::put('/records{id}', [\App\Http\Controllers\RecordController::class, 'update']);
Route::delete('/records{id}', [\App\Http\Controllers\RecordController::class, 'destroy']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard-personal', function () {
        return view('dashboard-personal');
    })->name('dashboard-personal');

    Route::get('/dashboard-tecnic', function () {
        return view('dashboard-tecnic');
    })->name('dashboard-tecnic');
});
