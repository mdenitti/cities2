<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();


    // This is the application bootstrap file (Laravel 11+). It configures and creates the application instance:

    // Application::configure(basePath: dirname(__DIR__)) — initializes the app, setting the root directory as the base path (one level up from bootstrap)

    // ->withRouting(...) — registers the route files:

    // web: — the main web routes (web.php)
    // commands: — Artisan console commands (console.php)
    // health: '/up' — a built-in health-check endpoint that returns a 200 OK response
    // ->withMiddleware(...) — configures global middleware:

    // redirectGuestsTo(...) — tells the auth middleware where to redirect unauthenticated users. Here it redirects them to the 'login' named route instead of the default /login
    // ->withExceptions(...) — registers a custom exception handler (currently empty, so defaults apply)

    // ->create() — builds and returns the configured Application instance