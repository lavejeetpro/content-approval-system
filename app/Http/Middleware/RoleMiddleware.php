<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Accepts one or more role names as arguments, e.g. role:manager,admin
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        $allowedValues = array_map(
            fn (string $name) => UserRole::fromName($name)->value,
            $roles
        );

        if (! in_array($user->role->value, $allowedValues, true)) {
            abort(403, 'Forbidden. Insufficient role.');
        }

        return $next($request);
    }
}
