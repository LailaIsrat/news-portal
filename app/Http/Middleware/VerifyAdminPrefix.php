<?php

namespace App\Http\Middleware;

use App\Models\RoleExtended;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class VerifyAdminPrefix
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

        $prefix = $request->route('adminPrefix');

        // Convert slug to role name: "super-admin" → "Super Admin"
        $roleName = Str::of($prefix)->replace('-', ' ')->title()->toString();

        // Verify user actually has this role
        if (!$user->hasRole($roleName)) {
            // Redirect to user's own admin dashboard
            $correctPrefix = self::getAdminPrefix($user);
            if ($correctPrefix) {
                return redirect('/' . $correctPrefix);
            }
            abort(403, 'You do not have the required role to access this area.');
        }

        // Set URL defaults so route() helpers auto-fill {adminPrefix}
        URL::defaults(['adminPrefix' => $prefix]);

        // Remove adminPrefix from route parameters so it doesn't get
        // injected into controller method signatures alongside model bindings.
        $request->route()->forgetParameter('adminPrefix');

        return $next($request);
    }

    /**
     * Get the admin URL prefix for a user based on their primary role.
     * Prefers the session-selected role when the user has multiple roles.
     */
    public static function getAdminPrefix($user = null): ?string
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return null;
        }

        $nonCustomerRoles = $user->roles->where('name', '!=', RoleExtended::ROLE_PUBLIC_USER);

        // Prefer the role the user explicitly selected this session
        $activeRoleName = session('active_admin_role');
        if ($activeRoleName) {
            $sessionRole = $nonCustomerRoles->firstWhere('name', $activeRoleName);
            if ($sessionRole) {
                return Str::slug($sessionRole->name);
            }
        }

        $role = $nonCustomerRoles->first();

        return $role ? Str::slug($role->name) : null;
    }
}