<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        // User must be authenticated
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        // Check whether the user's role is allowed
        if ($user->status !== 'active' || !in_array($user->role, $roles, true)) {
            abort(403, 'You are not authorized to access this resource.');
        }

        // Allow access
        return $next($request);
    }
}
