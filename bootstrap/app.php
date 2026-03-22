<?php
// =====================================================================
// FILE: bootstrap/app.php
// For LARAVEL 11 — replace existing file with this
// For Laravel 10, see the Kernel.php version below
// =====================================================================

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register the admin middleware alias
        // This lets you use ->middleware('auth.admin') in routes
        $middleware->alias([
            'auth.admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


// =====================================================================
// FOR LARAVEL 10 — app/Http/Kernel.php
// Add this to the $routeMiddleware array:
// =====================================================================
//
//  protected $routeMiddleware = [
//      ...existing middleware...
//
//      // Add this line:
//      'auth.admin' => \App\Http\Middleware\AdminMiddleware::class,
//  ];
//
// =====================================================================
