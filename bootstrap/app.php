<?php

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
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'surat.admin' => \App\Http\Middleware\EnsureSuratAdminAccess::class,
        ]);
        $middleware->web(append: [
            // Custom middleware can be appended here
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

