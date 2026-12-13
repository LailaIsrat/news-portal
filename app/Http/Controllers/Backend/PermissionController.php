<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Manager\Constants\PermissionManager;
use App\Models\RoleExtended;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Throwable;

class PermissionController extends Controller
{
    public static string $route = 'role-permission';

    /**
     * Display all roles and their assigned permission counts.
     * Also auto-syncs permissions from the PermissionManager config.
     */
    final public function index(Request $request): View
    {
        // Auto-sync: ensure all configured permissions exist in DB
        PermissionManager::syncPermissions();

        $cms_content = [
            'module'       => 'Role Permissions',
            'module_url'   => route(self::$route . '.index'),
            'active_title' => __('Role Permission Management'),
        ];

        $roles = (new RoleExtended())->getRoleListForRolePermissionManagement($request);

        return view('backend.modules.permission.index', compact('cms_content', 'roles'));
    }

    /**
     * Show the permissions assigned to a given role (read-only view).
     */
    final public function show(RoleExtended $rolePermission): View
    {
        PermissionManager::syncPermissions();

        $allPermissions = Permission::orderBy('name')->get()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0] ?? 'other';
        });

        $rolePermissions = $rolePermission->permissions->pluck('name')->toArray();

        $cms_content = [
            'module'       => 'Role Permissions',
            'module_url'   => route(self::$route . '.index'),
            'active_title' => 'View Permissions: ' . $rolePermission->name,
            'button_type'  => 'back',
            'button_title' => __('Back to List'),
            'button_url'   => route(self::$route . '.index'),
        ];

        return view('backend.modules.permission.show', compact('cms_content', 'rolePermission', 'allPermissions', 'rolePermissions'));
    }

    /**
     * Show the form to edit permissions for a given role.
     */
    final public function edit(RoleExtended $rolePermission): View
    {
        PermissionManager::syncPermissions();

        $allPermissions = Permission::orderBy('name')->get()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0] ?? 'other';
        });

        $rolePermissions = $rolePermission->permissions->pluck('name')->toArray();

        $cms_content = [
            'module'     => 'Role Permissions',
            'module_url' => route(self::$route . '.index'),
            'active_title' => __('Edit Page'),
            'button_type'  => 'list',
            'button_title' => __('Go Back to List'),
            'button_url'   => route(self::$route . '.index'),
        ];

        return view('backend.modules.permission.edit', compact('cms_content', 'rolePermission', 'allPermissions', 'rolePermissions'));
    }

    /**
     * Sync permissions for the given role.
     */
    final public function update(Request $request, RoleExtended $rolePermission): RedirectResponse
    {
        $request->validate([
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        try {
            DB::beginTransaction();
            $rolePermission->syncPermissions($request->input('permissions', []));
            success_alert(__('Permissions updated successfully for role: ' . $rolePermission->name));
            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('PERMISSION_UPDATE_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
        }

        return redirect()->route(self::$route . '.index');
    }

    /**
     * Remove all permissions from a given role (reset to zero).
     */
    final public function destroy(RoleExtended $rolePermission): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $rolePermission->syncPermissions([]);
            success_alert(__('All permissions removed from role: ' . $rolePermission->name));
            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('PERMISSION_RESET_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
        }

        return redirect()->route(self::$route . '.index');
    }

    /**
     * Regenerate all permissions from PermissionManager::getModules():
     * adds any newly defined permissions and removes any stale ones.
     */
    final public function regenerate(): RedirectResponse
    {
        try {
            $result = PermissionManager::regeneratePermissions();

            $added   = count($result['added']);
            $removed = count($result['removed']);

            $parts = [];
            if ($added > 0) {
                $parts[] = "{$added} permission(s) added: " . implode(', ', $result['added']);
            }
            if ($removed > 0) {
                $parts[] = "{$removed} stale permission(s) removed: " . implode(', ', $result['removed']);
            }
            if (empty($parts)) {
                $parts[] = 'All permissions are already up to date.';
            }

            success_alert(implode(' | ', $parts));
        } catch (Throwable $throwable) {
            app_error_log('PERMISSION_REGENERATE_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
        }

        return redirect()->route(self::$route . '.index');
    }
}