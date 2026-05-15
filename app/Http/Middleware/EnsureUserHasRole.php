<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $normalizedRoles = array_map(fn (string $role): string => strtolower($role), $roles);

        if (! $user || ! in_array(strtolower((string) $user->role), $normalizedRoles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
