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

        // ✅ Aliases match exactly what's used in routes/web.php
        $middleware->alias([
            'approved' => \App\Http\Middleware\CheckApprovalStatus::class,
            'admin'    => \App\Http\Middleware\IsAdmin::class,
            'maintenance' => \App\Http\Middleware\CheckMaintenanceMode::class,
        ]);

        // Enforce dynamic session timeout for all requests
        $middleware->append(\App\Http\Middleware\EnforceSessionTimeout::class);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();