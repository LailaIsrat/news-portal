<?php

namespace App\Http\Controllers;

use App\Models\SocialMedia;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Http\Requests\StoreSocialMediaRequest;
use App\Http\Requests\UpdateSocialMediaRequest;
use App\Manager\AccessControl\AccessControlTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Throwable;

class SocialMediaController extends Controller
{

    public static string $route = 'socialMedia';


   /**
    * Display a listing of the resource.
    */
   final public function index(Request $request): View
   {
       $cms_content = [
           'module'       => 'SocialMedia',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('SocialMedia List'),
           'button_type'  => 'create',
           'button_title' => __('Create New SocialMedia'),
           'button_url'   => route(self::$route . '.create'),
           'modal_target' => '#createSocialMediaModal',
       ];
       $socialMedias   = (new SocialMedia())->getSocialMediaList($request);
       $search      = $request->all();
       $columns               = [
            'name'             => 'Name',
            'status'           => 'Status',
            'created_at'       => 'Created At',
            'updated_at'       => 'Updated At',
        ];
       return view('backend.modules.socialMedia.index', compact('cms_content', 'socialMedias', 'search','columns'));
   }

   /**
    * Show the form for creating a new resource.
    */
   final public function create(): View
   {
       $cms_content = [
           'module'       => 'SocialMedia',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('Create New SocialMedia'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       return view('backend.modules.socialMedia.create', compact('cms_content'));
   }

   /**
    * Store a newly created resource in storage.
    */
   final public function store(StoreSocialMediaRequest $request): RedirectResponse
   {
       try {
            DB::beginTransaction();
            (new SocialMedia())->storeSocialMedia($request);
            success_alert(__('SocialMedia Created Successfully'));
            DB::commit();
       } catch (Throwable $throwable) {
           app_error_log('socialMedia_CREATED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back()->withInput();
       }
       return redirect()->route(self::$route . '.index');
   }

   /**
    * Display the specified resource.
    */
   final public function show(SocialMedia $socialMedia): View
   {
       $cms_content = [
           'module'       => 'SocialMedia',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('General Details'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       $socialMedia->load([
            'createdBy:id,name',
            'updatedBy:id,name'
        ]);
       return view('backend.modules.socialMedia.show', compact('cms_content', 'socialMedia'));
   }

   /**
    * Show the form for editing the specified resource.
    */
   final public function edit(SocialMedia $socialMedia): View
   {
       $cms_content = [
           'module'       => 'SocialMedia',
           'module_url'   => route(self::$route . '.index'),
           'active_title' => __('Edit SocialMedia'),
           'button_type'  => 'list',
           'button_title' => __('Go Back to List'),
           'button_url'   => route(self::$route . '.index'),
       ];
       return view('backend.modules.socialMedia.edit', compact('cms_content', 'socialMedia'));
   }

   /**
    * Update the specified resource in storage.
    */
   final public function update(UpdateSocialMediaRequest $request, SocialMedia $socialMedia):RedirectResponse
   {
       try {
           DB::beginTransaction();
           (new SocialMedia())->updateSocialMedia($request, $socialMedia);
           success_alert(__('SocialMedia Updated Successfully'));
           DB::commit();
       } catch (Throwable $throwable) {
           app_error_log('socialMedia_UPDATED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back()->withInput();
       }
       return redirect()->route(self::$route . '.index');
   }

   /**
    * Remove the specified resource from storage.
    */
   final public function destroy(SocialMedia $socialMedia): RedirectResponse
   {
       try {
           (new SocialMedia())->deleteSocialMedia($socialMedia);
           success_alert(__('SocialMedia Deleted Successfully'));
       } catch (Throwable $throwable) {
           app_error_log('socialMedia_DELETED_FAILED', $throwable, 'error');
           failed_alert($throwable->getMessage());
           return redirect()->back();
       }
       return redirect()->route(self::$route . '.index');
   }
}
