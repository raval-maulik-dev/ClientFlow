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
        $middleware->alias([
            'onboarding' => \App\Http\Middleware\EnsureBusinessProfileIsComplete::class,
            'plan.feature' => \App\Http\Middleware\RequirePlanFeature::class,
            'catalog.enabled' => \App\Http\Middleware\EnsureCatalogEnabled::class,
            'set.tenant' => \App\Http\Middleware\SetCurrentTenant::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
