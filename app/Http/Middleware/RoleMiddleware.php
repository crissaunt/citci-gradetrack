<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Checks that the authenticated user has one of the allowed roles.
     *
     * Usage in routes: ->middleware('role:admin,instructor')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Expand any comma-separated roles passed in middleware arguments
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $r) {
                $trimmed = trim($r);
                $allowedRoles[] = $trimmed;
                if ($trimmed === 'admin') {
                    $allowedRoles[] = 'system_admin';
                }
                if ($trimmed === 'system_admin') {
                    $allowedRoles[] = 'admin';
                }
            }
        }

        if (!in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Unauthorized. You do not have access to this resource.');
        }

        return $next($request);
    }
}
