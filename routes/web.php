<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RecordController;
use App\Models\Equipment;
use Illuminate\Support\Facades\Route;



// ---------- Visitante: páginas públicas ----------
Route::get('/', function () {
    return view('welcome', ['equipments' => Equipment::latest()->take(3)->get()]);
})->name('home');

Route::get('/equipments', [EquipmentController::class, 'index'])->name('equipments.index');
Route::get('/equipments/{equipment}', [EquipmentController::class, 'show'])->name('equipments.show');

Route::view('/how-it-works', 'how-it-works')->name('how-it-works');
Route::view('/contacts', 'contacts')->name('contacts');
Route::view('/dashboard-general', 'dashboard-general')->name('dashboard-general');

// ---------- Cliente: middleware auth (visitantes vão para o login) ----------
Route::middleware('auth')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::view('/dashboard-personal', 'dashboard-personal')->name('dashboard-personal');
    Route::get('/dashboard-personal', fn () => redirect()->route('dashboard-personal'))->name('dashboard-personal');
    Route::get('/records', [RecordController::class, 'index'])->name('records.index');
    Route::get('/records/{record}', [RecordController::class, 'show'])->name('records.show');
});

// ---------- Administrador: auth + Gate manage-platform (403 para os restantes) ----------
Route::middleware(['auth', 'can:manage-platform'])->group(function () {
    Route::view('/dashboard-tecnic', 'dashboard-tecnic')->name('dashboard-tecnic');
});
