<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/** Contrôle serveur du rôle : usage  ->middleware('role:manager,agent') */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            Log::warning('Accès refusé (rôle insuffisant)', [
                'user_id' => $user?->id, 'role' => $user?->role, 'url' => $request->fullUrl(),
            ]);
            abort(403, 'Vous n\'avez pas les droits nécessaires.');
        }

        return $next($request);
    }
}
