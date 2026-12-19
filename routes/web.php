<?php

use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\PermissionController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\TagController;
use App\Models\RoleExtended;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


// Customer Dashboard (Protected)
Route::middleware('auth')->group(function () {
    // Route::get('/dashboard', [FrontendController::class, 'dashboard'])->name('dashboard.customer');
});

// ─── Admin Routes ────────────────────────────────────────────────────────────
// Dynamic prefix: /super-admin/..., /billing-admin/..., /support-agent/..., etc.
// The {adminPrefix} is validated by the admin_prefix middleware against the user's role.

// Build constraint from actual role slugs so it doesn't capture frontend routes
$adminPrefixPattern = 'super-admin'; // safe fallback
try {
    $slugs = \Spatie\Permission\Models\Role::where('name', '!=', RoleExtended::ROLE_PUBLIC_USER)
        ->pluck('name')
        ->map(fn($n) => \Illuminate\Support\Str::slug($n))
        ->filter()
        ->toArray();
    if (!empty($slugs)) {
        $adminPrefixPattern = implode('|', $slugs);
    }
} catch (\Throwable $e) {
    // DB not available (e.g. during migrate) — fallback is fine
}

Route::group([
    'prefix'     => '{adminPrefix}',
    'middleware'  => ['auth', 'admin_prefix'],
    'where'      => ['adminPrefix' => $adminPrefixPattern],
], function () {

    // ── Dashboard (all admin roles) ──────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Super Admin Only: role & permission management ───────────────────
    Route::middleware('role:' . RoleExtended::ROLE_SUPER_ADMIN)->group(function () {
        Route::resource('role', RoleController::class)->except('show');
        Route::get('activity-logs/{model}/{id}', [ActivityLogController::class, 'show'])
            ->whereNumber('id')
            ->name('activity-logs.show');
        Route::get('role-assign', [UserController::class, 'AllUserList'])->name('role-assign');
        Route::post('role-assign-post/{user}', [UserController::class, 'AssignRoleToUser'])->name('role-assign-post');
        Route::resource('role-permission', PermissionController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::post('role-permission/regenerate', [PermissionController::class, 'regenerate'])->name('role-permission.regenerate');
    });

    Route::resource('social-media', SocialMediaController::class)->parameters(['social-media' => 'social_media'])->middleware('check_resource_permission:social-media');
    Route::resource('tag', TagController::class)->middleware('check_resource_permission:tag');
    Route::resource('reaction', ReactionController::class)->middleware('check_resource_permission:reaction');
    // Route::resource('tag', TagController::class)->only(['index', 'show', 'store', 'update', 'destroy'])->middleware('check_resource_permission:tag');
    // Route::resource('reaction', ReactionController::class)->only(['index', 'show', 'store', 'update', 'destroy'])->middleware('check_resource_permission:reaction');
});

Route::get('/cache-clear', [DashboardController::class, 'cache_clear'])->name('cache-clear');
Route::get('/cache-generate', [DashboardController::class, 'cache_generate'])->name('cache-generate');

require __DIR__ . '/auth.php';