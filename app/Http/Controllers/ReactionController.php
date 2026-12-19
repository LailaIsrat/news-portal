<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReactionRequest;
use App\Http\Requests\UpdateReactionRequest;
use App\Models\Reaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ReactionController extends Controller
{
    public static string $route = 'reaction';

    final public function index(Request $request): View
    {
        $cms_content = [
            'module' => 'Reaction',
            'module_url' => route(self::$route . '.index'),
            'active_title' => __('Reaction List'),
            'button_type' => 'create',
            'button_title' => __('Create New Reaction'),
            'button_url' => route(self::$route . '.index'),
            'modal_target' => '#createReactionModal',
        ];
        $reactions = (new Reaction())->getReactionList($request);
        $search = $request->all();

        return view('backend.modules.reaction.index', compact('cms_content', 'reactions', 'search'));
    }

    final public function store(StoreReactionRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new Reaction())->storeReaction($request);
            DB::commit();
            success_alert(__('Reaction Created Successfully'));
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('REACTION_CREATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back()->withInput();
        }

        return redirect()->route(self::$route . '.index');
    }

    final public function show(Reaction $reaction): View
    {
        $cms_content = [
            'module' => 'Reaction',
            'module_url' => route(self::$route . '.index'),
            'active_title' => __('Reaction Details'),
            'button_type' => 'list',
            'button_title' => __('Back to Reactions'),
            'button_url' => route(self::$route . '.index'),
        ];
        $reaction->load(['createdBy:id,name', 'updatedBy:id,name']);

        return view('backend.modules.reaction.show', compact('cms_content', 'reaction'));
    }

    final public function update(UpdateReactionRequest $request, Reaction $reaction): RedirectResponse
    {
        try {
            DB::beginTransaction();
            (new Reaction())->updateReaction($request, $reaction);
            DB::commit();
            success_alert(__('Reaction Updated Successfully'));
        } catch (Throwable $throwable) {
            DB::rollBack();
            app_error_log('REACTION_UPDATED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back()->withInput();
        }

        return redirect()->route(self::$route . '.index');
    }

    final public function destroy(Reaction $reaction): RedirectResponse
    {
        try {
            (new Reaction())->deleteReaction($reaction);
            success_alert(__('Reaction Deleted Successfully'));
        } catch (Throwable $throwable) {
            app_error_log('REACTION_DELETED_FAILED', $throwable, 'error');
            failed_alert($throwable->getMessage());

            return redirect()->back();
        }

        return redirect()->route(self::$route . '.index');
    }
}
