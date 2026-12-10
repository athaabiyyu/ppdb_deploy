<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\CheckAdminSession::class,
            'admin.role' => \App\Http\Middleware\CheckAdminRole::class,
            'student.session' => \App\Http\Middleware\StudentSession::class,
            'student.access' => \App\Http\Middleware\StudentAccess::class,
            'AdminHelper' => App\Helpers\AdminHelper::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();