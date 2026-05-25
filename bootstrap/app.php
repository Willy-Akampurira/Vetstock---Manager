<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(function () {
        // ✅ Define your routes here
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        Route::middleware('console')
            ->group(base_path('routes/console.php'));

        Route::get('/up', fn () => ['status' => 'ok']); // health check
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append([
            \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
            \App\Http\Middleware\TenantMiddleware::class, // add if you want tenant middleware globally
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();   // ✅ Laravel 12 still uses create()
