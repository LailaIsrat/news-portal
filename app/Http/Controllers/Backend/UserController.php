<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    final public function AllUserList(Request $request): View
    {
        $cms_content = [
            'module'       => 'Assign Role',
            'module_url'   => route('role-assign'),
            'active_title' => __('Assign Role to User'),

        ];
        $users = (new User())->getUserListWithRoles($request);
        $roles  = Role::orderBy('name')->get();
        $search = $request->all();
        $columns = [
            'name'       => 'Name',
            'email'      => 'Email',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];

        return view('backend.modules.user.role-assign', compact('users', 'roles', 'search', 'cms_content', 'columns'));
    }

    /**
     * Sync roles for a single user.
     */
    final public function AssignRoleToUser(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $user->syncRoles($request->input('roles', []));

        success_alert(__('Roles assigned successfully'));

        return redirect()->route('role-assign');
    }
}
