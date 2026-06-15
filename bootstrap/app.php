<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle ModelNotFoundException for API requests
        $exceptions->render(function (ModelNotFoundException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'error' => 'Resource not found',
                    'message' => $e->getMessage(),
                ], 404)->header('Content-Type', 'application/json');
            }
        });

        // JSON responses for other exceptions in API
        $exceptions->render(function (\Exception $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'type' => class_basename($e),
                ], 
                method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500
                )->header('Content-Type', 'application/json');
            }
        });
    })->create();
