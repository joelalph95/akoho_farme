<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => EnsureRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Journalisation des tentatives d'accès interdit (retourne null => rendu normal ensuite)
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            Log::warning('Accès interdit', ['user_id' => $request->user()?->id, 'url' => $request->fullUrl()]);
        });

        // Une donnée d'une autre exploitation est invisible (scope) => 404 ; on le trace
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($e->getPrevious() instanceof ModelNotFoundException && $request->user()) {
                Log::notice('Ressource introuvable ou hors exploitation', ['user_id' => $request->user()->id, 'url' => $request->fullUrl()]);
            }
        });
    })->create();
