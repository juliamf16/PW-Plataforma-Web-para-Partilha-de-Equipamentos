<?php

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

Route::get('/reservations', function () {
    return view('reservations');
});

Route::get('/dashboard-general', function () {
    return view('dashboard-general');
});

Route::get('/contacts', function () {
    return view('contacts');
});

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
