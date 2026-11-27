<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    /**
     * Accès réservé à l'équipe.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! ($user->isAdmin() || $user->isOrganizer())) {
            if ($request->expectsJson()) {
                abort(403, 'Accès réservé à l\'équipe.');
            }

            return redirect()
                ->route('admin.login')
                ->with('error', 'Accès réservé à l\'équipe.');
        }

        return $next($request);
    }
}
