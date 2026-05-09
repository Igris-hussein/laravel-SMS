<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isStudent()) {
            if ($request->user()?->isAdmin()) {
                return redirect()->route('dashboard')->with('error', 'That area is for students only.');
            }

            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
