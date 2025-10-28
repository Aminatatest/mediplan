<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle($request, \Closure $next, ...$roles)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    $user = auth()->user();
    if (!in_array($user->role, $roles, true)) {
        abort(403);
    }
    return $next($request);
}
}
