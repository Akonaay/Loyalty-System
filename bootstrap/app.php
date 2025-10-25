<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsCR;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions as ConfigurationExceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append([IsAdmin::class, IsCR::class]);
    })
    ->withExceptions(function (ConfigurationExceptions $exceptions): void {
        //
    })->create();
