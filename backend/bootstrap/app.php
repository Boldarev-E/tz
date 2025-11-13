<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // КРИТИЧНО для Nginx reverse proxy!
        // Доверяем заголовкам от Nginx (X-Forwarded-*)
        $middleware->trustProxies(at: '*');

        // Включаем Sanctum middleware для SPA (cookie-based auth)
        $middleware->statefulApi();

        // Rate limiting для API - 60 запросов в минуту
        $middleware->throttleApi('60,1');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
