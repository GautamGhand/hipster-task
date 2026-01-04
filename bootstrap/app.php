<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('admin/*')) {
                return response()->redirectTo(route('admin.login'));
            }
            return response()->redirectTo(route('customer.login'));
        });

        $middleware->redirectUsersTo(function ($request) {
            if (Auth::guard('admin')->check()) {
                return response()->redirectTo(route('admin.dashboard'));
            }
            if (Auth::guard('customer')->check()) {
                return response()->redirectTo(route('customer.dashboard'));
            }
            return null;
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
