<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        api: __DIR__.'/../routes/api.php',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
            Route::middleware('web')
                ->group(base_path('routes/officer.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'super.admin.only' => \App\Http\Middleware\SuperAdminOnlyMiddleware::class,
            'verified.athlete' => \App\Http\Middleware\VerifiedAthleteMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
            'state.access' => \App\Http\Middleware\StateAccessMiddleware::class,
            'check.user.status' => \App\Http\Middleware\CheckUserStatus::class,
            'api.key' => \App\Http\Middleware\ApiKeyMiddleware::class,
            'officer' => \App\Http\Middleware\OfficerMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();