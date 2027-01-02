<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** حماية صفحات لوحة المنسق (حارس coordinator فقط، منفصل عن web و admin) */
class CoordinatorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('coordinator')->check()) {
            if ($request->expectsJson()) {
                throw new AuthenticationException(guards: ['coordinator']);
            }

            return redirect()->guest(route('coordinator.login'));
        }

        return $next($request);
    }
}
