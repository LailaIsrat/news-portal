<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Manager\ActivityLogManager;
use App\Models\Reaction;
use App\Models\RoleExtended;
use App\Models\SocialMedia;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    final public function show(Request $request, string $model, int $id): JsonResponse
    {
        $subject = match ($model) {
            'role' => RoleExtended::withTrashed()->findOrFail($id),
            'social-media' => SocialMedia::withTrashed()->findOrFail($id),
            'tag' => Tag::withTrashed()->findOrFail($id),
            'reaction' => Reaction::withTrashed()->findOrFail($id),
            default => abort(404),
        };
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $activityPage = ActivityLogManager::getActivityLogs($subject, $perPage);
        $pagination = $activityPage->toArray();

        return response()->json([
            'success' => true,
            'activities' => $pagination['data'],
            'pagination' => [
                'current_page' => $pagination['current_page'],
                'last_page' => $pagination['last_page'],
                'per_page' => $pagination['per_page'],
                'total' => $pagination['total'],
                'from' => $pagination['from'],
                'to' => $pagination['to'],
                'links' => $pagination['links'],
            ],
        ]);
    }
}
