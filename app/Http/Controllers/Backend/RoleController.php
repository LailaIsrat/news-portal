<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\RoleExtended;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class RoleController extends Controller
{
    public static string $route = 'role';


    /**
     * Display a listing of the resource.
     */
    final public function index(Request $request): View
    {
        $cms_content = [
            'module'       => 'Role',
            'module_url'   => route(self::$route . '.index'),
            'active_title' => __('Role List'),
            'button_type'  => 'create',
            'button_title' => __('Create New Role'),
            'button_url'   => route(self::$route . '.create'),
            'modal_target' => '#createRoleModal',
        ];
        $roles   = (new RoleExtended())->getRoleList($request);
        $search      = $request->all();
        $columns               = [
            'name'             => 'Name',
            'created_at'       => 'Created At',
            'updated_at'       => 'Updated At',
        ];
        return view('backend.modules.role.index', compact('cms_content', 'roles', 'search', 'columns'));
    }



    /**
     * Store a newly created resource in storage.
     */
    final public function store(StoreRoleRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new RoleExtended())->storeRole($request);
            success_alert(__('Role Created Successfully'));
            DB::commit();
        } catch (Throwable $throwable) {
            app_error_log('ROLE_CREATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
            return redirect()->back()->withInput();
        }
        return redirect()->route(self::$route . '.index');
    }


    /**
     * Update the specified resource in storage.
     */
    final public function update(UpdateRoleRequest $request, RoleExtended $role): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new RoleExtended())->updateRole($request, $role);
            success_alert(__('Role Updated Successfully'));
            DB::commit();
        } catch (Throwable $throwable) {
            app_error_log('ROLE_UPDATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
            return redirect()->back()->withInput();
        }
        return redirect()->route(self::$route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    final public function destroy(RoleExtended $role): RedirectResponse
    {
        try {
            (new RoleExtended())->deleteRole($role);
            success_alert(__('Role Deleted Successfully'));
        } catch (Throwable $throwable) {
            app_error_log('ROLE_DELETED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());
            return redirect()->back();
        }
        return redirect()->route(self::$route . '.index');
    }
}