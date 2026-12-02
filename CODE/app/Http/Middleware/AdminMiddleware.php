<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $isAdmin = method_exists($user, 'isAdmin')
            ? $user->isAdmin()
            : ($user->role === 'admin');

        if (! $isAdmin) {
            abort(403, 'Unauthorized action. Admin access required.');
        }

        return $next($request);
    }
}