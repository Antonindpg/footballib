<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRoleAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Comprovar si està autenticat
        if (!Auth::guard('sanctum')->check()) {
            return response()->json(['message' => 'No autenticat'], 401);
        }

        // Comprovar si és admin
        if (!Auth::guard('sanctum')->user()->isAdmin()) {
            return response()->json(['message' => 'Accés denegat: permisos insuficients'], 403);
        }
                 
        return $next($request);
    }
}
