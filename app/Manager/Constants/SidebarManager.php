<?php

namespace App\Manager\Constants;

use Illuminate\Support\Facades\Request;

class SidebarManager
{

    private static array $sections = [
        'dashboard'          => ['dashboard'],

        // role
        'roleDependency'     => ['role.*', 'role-assign', 'role-assign-post', 'role-permission.*'],
        'role'               => ['role.*'],
        'role-assign'        => ['role-assign', 'role-assign-post'],
        'role-permission'    => ['role-permission.*'],

        // ticket
        // 'ticket'             => ['admin.tickets.*'],

        // Settings
        // 'accessoryDependency' => ['settings.*', 'social-media.*', 'country.*', 'page.*', 'newsletter.*'],
        // 'settings'            => ['settings.*'],
        'social-media'        => ['social-media.*'],
        'tag'                 => ['tag.*'],
        'reaction'            => ['reaction.*'],
        'pre-requisite'       => ['social-media.*', 'tag.*', 'reaction.*'],
        // 'country'             => ['country.*'],
        // 'page'                => ['page.*'],
        // 'newsletter'          => ['newsletter.*'],


        // 'product'             => ['product.*'],
        // 'order'               => ['order.*'],



    ];

    public static function isSectionActive(string $sectionName): bool
    {
        if (!isset(self::$sections[$sectionName])) {
            return false;
        }

        foreach (self::$sections[$sectionName] as $pattern) {
            if (Request::routeIs($pattern)) {
                return true;
            }
        }
        return false;
    }

    public static function isLinkActive(string $routeNameOrPattern): bool
    {
        if (isset(self::$sections[$routeNameOrPattern])) {
            return self::isSectionActive($routeNameOrPattern);
        }
        return Request::routeIs($routeNameOrPattern);
    }
}
