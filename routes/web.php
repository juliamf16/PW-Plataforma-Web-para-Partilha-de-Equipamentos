<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\Admin;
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
Route::get('/dashboard-general', [DashboardController::class, 'general'])->name('dashboard-general');

// ---------- Cliente: middleware auth (visitantes vão para o login) ----------
Route::middleware('auth')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/dashboard-personal', [DashboardController::class, 'personal'])->name('dashboard-personal');
    Route::get('/records', [RecordController::class, 'index'])->name('records.index');
    Route::get('/records/{record}', [RecordController::class, 'show'])->name('records.show');
});

// ---------- Administrador: auth + Gate manage-platform (403 para os restantes) ----------
Route::middleware(['auth', 'can:manage-platform'])->group(function () {
    Route::get('/dashboard-tecnic', [DashboardController::class, 'technic'])->name('dashboard-tecnic');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.equipments.index'))->name('home');

        Route::resource('equipments', Admin\EquipmentController::class)->except('show');
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::resource('reservations', Admin\ReservationController::class)->except('show');
        Route::resource('records', Admin\RecordController::class)->except('show');

        Route::patch('reservations/{reservation}/return', [Admin\ReservationController::class, 'markReturned'])
            ->name('reservations.return');
    });

});
