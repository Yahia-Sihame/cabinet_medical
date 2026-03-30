<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // middleware ديال الويب
        $middleware->web([
            // تقدر تزيد middleware عام هنا إلا بغيتي
        ]);

        // هنا نسجلو middleware بالاسم باش نستعملوه فـ routes
    $middleware->alias([
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    'role' => RoleMiddleware::class, // ✅ هادي ضرورية
]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    });
