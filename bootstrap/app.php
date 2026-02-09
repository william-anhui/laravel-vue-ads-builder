<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(\App\Http\Middleware\TrackCors::class);
        $middleware->prepend(\Illuminate\Http\Middleware\HandleCors::class);

        $middleware->alias([
            'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            if ($e instanceof ValidationException) {
                return api_res(false, $e->getMessage(), $e->errors(), $e->status);
            }

            if ($e instanceof AuthenticationException) {
                return api_res(false, $e->getMessage() ?: 'Unauthenticated.', [], 401);
            }

            if ($e instanceof AuthorizationException) {
                return api_res(false, $e->getMessage() ?: 'Forbidden.', [], 403);
            }

            if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                return api_res(false, 'Not found.', [], 404);
            }

            if ($e instanceof HttpExceptionInterface) {
                return api_res(false, $e->getMessage() ?: 'Request error.', [], $e->getStatusCode());
            }

            $message = config('app.debug') ? $e->getMessage() : 'Server error.';
            return api_res(false, $message, [], 500);
        });
    })->create();
