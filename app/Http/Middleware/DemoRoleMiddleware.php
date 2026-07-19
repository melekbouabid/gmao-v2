<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoRoleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Role impersonation via query string is a demo convenience only.
        // Never honor it in production, where it would allow trivial
        // privilege escalation (e.g. ?role=administrateur).
        if (app()->environment('production')) {
            return $next($request);
        }

        $role = $request->query('role');

        if (is_string($role) && in_array($role, User::roles(), true)) {
            $request->session()->put('demo_role', $role);
        }

        return $next($request);
    }
}
