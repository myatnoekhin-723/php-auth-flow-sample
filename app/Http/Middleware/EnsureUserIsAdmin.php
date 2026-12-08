<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// APPROACH 1 (used for /admin): a custom middleware.
// Runs AFTER 'auth', so we know a user is logged in; here we only check the role.
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->isAdmin()) {
            // Stops the request and renders resources/views/errors/403.blade.php
            abort(403);
        }

        // Allowed: pass the request on to the next middleware / the controller.
        return $next($request);
    }
}
