<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'check.customer.status' => \App\Http\Middleware\CheckCustomerStatus::class,
            'check.subscription' => \App\Http\Middleware\CheckVendorSubscription::class,
            'check.adSubscription' => \App\Http\Middleware\CheckVendorAdSubscription::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return new JsonResponse(['code' => 401, 'message' => 'Unauthenticated'], 401);
            }

            return redirect()->guest(route('login'));
        });

        $exceptions->render(function (AuthorizationException $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return new JsonResponse([
                    'code' => 403,
                    'message' => 'Forbidden',
                    'error' => $e->getMessage(),
                ], 403);
            }
        });

        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return new JsonResponse([
                    'code' => 500,
                    'message' => 'Server error occurred.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }

            return null;
        });
    })->withSchedule(function (Schedule $schedule) {
        $schedule->command('reminders:send')->everyMinute();
        $schedule->command('auto:approve')->everyMinute();

    })->create();
