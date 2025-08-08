<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle($request, Closure $next, ...$roles)
{
    if (!$request->user()) {
        return redirect('/login');
    }

    // Flatten roles if passed as array (role:admin,pharmacist)
    $roles = collect($roles)->flatMap(function ($role) {
        return explode(',', $role);
    })->toArray();

    foreach ($roles as $role) {
        if ($request->user()->hasRole($role)) {
            return $next($request);
        }
    }

    abort(403, 'Unauthorized action.');
}

 
    }
