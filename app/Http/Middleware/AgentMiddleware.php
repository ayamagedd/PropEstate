<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restricts access to agent-level routes.
 * Allows agents and admins; blocks buyers.
 */
class AgentMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to access this area.');
        }

        $user = auth()->user();

        // Admins always have access
        if ($user->is_admin) {
            return $next($request);
        }

        // Agents have access
        if ($user->role === 'agent') {
            return $next($request);
        }

        abort(403, 'Unauthorized — Agent access required.');
    }
}
