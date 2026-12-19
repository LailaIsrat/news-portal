<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class TagController extends Controller
{
    public static string $route = 'tag';

    final public function index(Request $request): View
    {
        $cms_content = [
            'module' => 'Tag',
            'module_url' => route(self::$route . '.index'),
            'active_title' => __('Tag List'),
            'button_type' => 'create',
            'button_title' => __('Create New Tag'),
            'button_url' => route(self::$route . '.index'),
            'modal_target' => '#createTagModal',
        ];
        $tags = (new Tag())->getTagList($request);
        $search = $request->all();

        return view('backend.modules.tag.index', compact('cms_content', 'tags', 'search'));
    }

    final public function store(StoreTagRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new Tag())->storeTag($request);
            DB::commit();
            success_alert(__('Tag Created Successfully'));
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('TAG_CREATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back()->withInput();
        }

        return redirect()->route(self::$route . '.index');
    }

    final public function show(Tag $tag): View
    {
        $cms_content = [
            'module' => 'Tag',
            'module_url' => route(self::$route . '.index'),
            'active_title' => __('Tag Details'),
            'button_type' => 'list',
            'button_title' => __('Back to Tags'),
            'button_url' => route(self::$route . '.index'),
        ];
        $tag->load(['createdBy:id,name', 'updatedBy:id,name']);

        return view('backend.modules.tag.show', compact('cms_content', 'tag'));
    }

    final public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new Tag())->updateTag($request, $tag);
            DB::commit();
            success_alert(__('Tag Updated Successfully'));
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('TAG_UPDATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back()->withInput();
        }

        return redirect()->route(self::$route . '.index');
    }

    final public function destroy(Tag $tag): RedirectResponse
    {
        try {
            (new Tag())->deleteTag($tag);
            success_alert(__('Tag Deleted Successfully'));
        } catch (Throwable $throwable) {
            app_error_log('TAG_DELETED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back();
        }

        return redirect()->route(self::$route . '.index');
    }
}
