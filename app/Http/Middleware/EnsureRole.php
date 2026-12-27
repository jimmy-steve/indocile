<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->is_active) {
            abort(403, 'Votre compte est désactivé.');
        }

        if (!$user->hasRole(...$roles)) {
            abort(403, 'Vous ne possédez pas les permissions nécessaires.');
        }

        return $next($request);
    }
}
