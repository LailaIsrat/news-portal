<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Symfony\Component\HttpFoundation\Response;

class CheckResourcePermission
{
    /**
     * Automatically map resource route actions to granular permissions.
     *
     * Usage: ->middleware('check_resource_permission:category')
     *
     * index / show   → module.view
     * create / store  → module.create
     * edit / update   → module.edit
     * destroy         → module.delete
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        // Super Admin bypasses all permission checks
        if ($user->hasRole('Super Admin')) {
            return $next($request);
        }

        $routeName = $request->route()?->getName() ?? '';
        $action    = last(explode('.', $routeName));

        $permission = match ($action) {
            'index', 'show' => "{$module}.view",
            'create', 'store' => "{$module}.create",
            'edit', 'update'  => "{$module}.edit",
            'destroy'         => "{$module}.delete",
            default           => "{$module}.view",
        };

        try {
            if (!$user->hasPermissionTo($permission)) {
                abort(403, 'You do not have permission to access this resource.');
            }
        } catch (PermissionDoesNotExist $e) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}