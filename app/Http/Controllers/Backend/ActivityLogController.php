<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Manager\ActivityLogManager;
use App\Models\RoleExtended;
use App\Models\SocialMedia;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    final public function show(string $model, int $id): JsonResponse
    {
        $subject = match ($model) {
            'role' => RoleExtended::withTrashed()->findOrFail($id),
            'social-media' => SocialMedia::withTrashed()->findOrFail($id),
            default => abort(404),
        };

        return response()->json([
            'success' => true,
            'activities' => ActivityLogManager::getActivityLogs($subject),
        ]);
    }
}
