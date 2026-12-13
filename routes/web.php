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

Route::get('/contacts', function () {
    return view('contacts');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
