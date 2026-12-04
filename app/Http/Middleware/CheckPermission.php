<?php

namespace App\Http\Middleware;

use App\Models\RoleExtended;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        // Super Admin bypasses all permission checks
        // if ($user->hasRole('Super Admin')) {
        //     return $next($request);
        // }
        if ($user->hasRole(RoleExtended::ROLE_SUPER_ADMIN)) {
            return $next($request);
        }
        if (!$user->hasPermissionTo($permission)) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}