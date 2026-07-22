<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {

        $admin = auth('dash')->user();


        if(!$admin || !in_array($admin->role, $roles))
        {
            abort(403);
        }


        return $next($request);
    }
}