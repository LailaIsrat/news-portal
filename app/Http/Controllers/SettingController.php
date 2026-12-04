<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Manager\AccessControl\AccessControlTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Throwable;

class SettingController extends Controller
{

    public static string $route = 'setting';


   /**
    * Display a listing of the resource.
    */
   final public function index(Request $request): View
   {
       $cms_content = [
           'module'       => 'Setting',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('Setting List'),
           'button_type'  => 'create',
           'button_title' => __('Create New Setting'),
           'button_url'   => route(self::$route . '.create'),
           'modal_target' => '#createSettingModal',
       ];
       $settings   = (new Setting())->getSettingList($request);
       $search      = $request->all();
       $columns               = [
            'name'             => 'Name',
            'status'           => 'Status',
            'created_at'       => 'Created At',
            'updated_at'       => 'Updated At',
        ];
       return view('backend.modules.setting.index', compact('cms_content', 'settings', 'search','columns'));
   }

   /**
    * Show the form for creating a new resource.
    */
   final public function create(): View
   {
       $cms_content = [
           'module'       => 'Setting',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('Create New Setting'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       return view('backend.modules.setting.create', compact('cms_content'));
   }

   /**
    * Store a newly created resource in storage.
    */
   final public function store(StoreSettingRequest $request): RedirectResponse
   {
       try {
            DB::beginTransaction();
            (new Setting())->storeSetting($request);
            success_alert(__('Setting Created Successfully'));
            DB::commit();
       } catch (Throwable $throwable) {
           app_error_log('setting_CREATED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back()->withInput();
       }
       return redirect()->route(self::$route . '.index');
   }

   /**
    * Display the specified resource.
    */
   final public function show(Setting $setting): View
   {
       $cms_content = [
           'module'       => 'Setting',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('General Details'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       $setting->load([
            'createdBy:id,name',
            'updatedBy:id,name'
        ]);
       return view('backend.modules.setting.show', compact('cms_content', 'setting'));
   }

   /**
    * Show the form for editing the specified resource.
    */
   final public function edit(Setting $setting): View
   {
       $cms_content = [
           'module'       => 'Setting',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('Edit Setting'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       return view('backend.modules.setting.edit', compact('cms_content', 'setting'));
   }

   /**
    * Update the specified resource in storage.
    */
   final public function update(UpdateSettingRequest $request, Setting $setting):RedirectResponse
   {
       try {
           DB::beginTransaction();
           (new Setting())->updateSetting($request, $setting);
           success_alert(__('Setting Updated Successfully'));
           DB::commit();
       } catch (Throwable $throwable) {
           app_error_log('setting_UPDATED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back()->withInput();
       }
       return redirect()->route(self::$route . '.index');
   }

   /**
    * Remove the specified resource from storage.
    */
   final public function destroy(Setting $setting): RedirectResponse
   {
       try {
           (new Setting())->deleteSetting($setting);
           success_alert(__('Setting Deleted Successfully'));
       } catch (Throwable $throwable) {
           app_error_log('setting_DELETED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back();
       }
       return redirect()->route(self::$route . '.index');
   }
}
