<?php

namespace App\Manager\Constants;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionManager
{
    /**
     * All modules with their available actions.
     * Add a new entry here and permissions are auto-created on next page load.
     */
    public static function getModules(): array
    {
        return [
            'dashboard'                 => ['view'],
            // 'product'                   => ['view', 'create', 'edit', 'delete', 'show'],
            // 'category'                  => ['view', 'create', 'edit', 'delete'],
            // 'order'                     => ['view', 'delete', 'show'],
            // 'brand'                     => ['view', 'create', 'edit', 'delete'],
            // 'price-plan'                => ['view', 'create', 'edit', 'delete'],
            // 'pricing-attribute'         => ['view', 'create', 'edit', 'delete', 'show'],
            // 'review'                    => ['view', 'create', 'edit', 'delete'],
            // 'faq'                       => ['view', 'create', 'edit', 'delete'],
            // 'country'                   => ['view', 'create', 'edit', 'delete'],
            // 'blog-category'             => ['view', 'create', 'edit', 'delete'],
            // 'blog'                      => ['view', 'create', 'edit', 'delete', 'show'],
            // 'page'                      => ['view', 'create', 'edit', 'delete', 'show'],
            // 'newsletter'                => ['view', 'create', 'edit', 'delete'],
            'social-media'              => ['view', 'create', 'edit', 'delete'],
            'tag'                       => ['view', 'create', 'edit', 'delete'],
            'reaction'                  => ['view', 'create', 'edit', 'delete'],
            // 'settings'                  => ['view', 'edit'],
            // 'infrastructure-core-value' => ['view', 'create', 'edit', 'delete'],
            'role'                      => ['view', 'create', 'edit', 'delete'],
            'role-assign'               => ['view', 'edit'],
            'role-permission'           => ['view', 'edit', 'delete', 'show'],
            // 'ticket'                    => ['view', 'create', 'edit', 'delete', 'show'],
            // 'activity-log'              => ['view'],
        ];
    }

    /**
     * Ensure every module.action permission exists in the DB.
     * Safe to call on every request — uses firstOrCreate.
     */
    public static function syncPermissions(): void
    {
        $existing = Permission::where('guard_name', 'web')->pluck('name')->toArray();
        $needed   = [];

        foreach (self::getModules() as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$module}.{$action}";
                if (!in_array($name, $existing, true)) {
                    $needed[] = ['name' => $name, 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()];
                }
            }
        }

        if (!empty($needed)) {
            Permission::insert($needed);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }
    }

    /**
     * Full regeneration:
     *  1. Insert any permissions defined in getModules() that are missing from DB.
     *  2. Delete (and detach from all roles) any permissions in DB that are NOT in getModules().
     *
     * Returns ['added' => [...], 'removed' => [...]]
     */
    public static function regeneratePermissions(): array
    {
        $defined = [];
        foreach (self::getModules() as $module => $actions) {
            foreach ($actions as $action) {
                $defined[] = "{$module}.{$action}";
            }
        }

        $existing = Permission::where('guard_name', 'web')->pluck('name')->toArray();

        // Add missing
        $toAdd = array_diff($defined, $existing);
        if (!empty($toAdd)) {
            Permission::insert(array_map(fn($name) => [
                'name'       => $name,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ], array_values($toAdd)));
        }

        // Remove stale (permissions in DB but no longer in getModules())
        $toRemove = array_diff($existing, $defined);
        if (!empty($toRemove)) {
            // Detach from all roles first, then delete
            $stale = Permission::where('guard_name', 'web')->whereIn('name', $toRemove)->get();
            foreach ($stale as $perm) {
                $perm->roles()->detach();
            }
            Permission::where('guard_name', 'web')->whereIn('name', $toRemove)->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return [
            'added'   => array_values($toAdd),
            'removed' => array_values($toRemove),
        ];
    }


    public static function hasPermission(string $permission): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        return $user->hasPermissionTo($permission);
    }

    /**
     * Check if user can access any action within a module.
     */
    public static function canAccessModule(string $module): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $actions = self::getModules()[$module] ?? [];
        foreach ($actions as $action) {
            try {
                if ($user->hasPermissionTo("{$module}.{$action}")) {
                    return true;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return false;
    }
}
