<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Visitantes que tentam aceder a uma rota protegida vão para o login
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));

        // Utilizadores já autenticados que abrem o login/registo vão para os equipamentos
        $middleware->redirectUsersTo('/equipments');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
