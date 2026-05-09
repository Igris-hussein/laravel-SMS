<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            if ($request->user()?->isStudent()) {
                return redirect()->route('profile')->with('error', 'That area is for administrators only.');
            }

            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
