<?php

namespace App\Models;

use App\Enum\CommonStatus;
use App\Manager\Constants\GlobalConstants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class SocialMedia extends Model
{
    use HasFactory, HasRoles, SoftDeletes, LogsActivity;

    protected $guarded = [];


    protected function casts(): array
    {
        return [
            'status' => CommonStatus::class,
        ];
    }

    public const ICON_TYPE_FONT = 1;
    public const ICON_TYPE_SVG = 2;
    public const ICON_TYPE_LIST = [
        self::ICON_TYPE_FONT => 'Font Icon',
        self::ICON_TYPE_SVG => 'SVG Icon',
    ];
    final public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }

    public function getSocialMediaList(Request $request, array|null $columns = null)
    {
        $query = self::query();
        if ($columns) {
            $query->select($columns);
        }
        if ($request->input('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->input('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->input('order_by_column')) {
            $direction = $request->input('order_by', 'asc');
            $query->orderBy($request->input('order_by_column', 'id'), $direction);
        } else {
            $query->orderByDesc('id');
        }
        return $query->paginate($request->input('per_page', GlobalConstants::DEFAULT_PAGINATION));
    }


    private function prepareData(Request $request, SocialMedia $socialMedia = null): array
    {
        $data = [
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
            'status' => $request->input('status'),
            'icon' => $request->input('icon'),
            'svg_icon' => $request->input('svg_icon'),
            'icon_type' => $request->input('icon_type'),
        ];
        if ($socialMedia) {
            $data['updated_by'] = Auth::id();
        } else {
            $data['created_by'] = Auth::id();
        }
        return $data;
    }

    final public function storeSocialMedia(Request $request): Model
    {
        return self::query()->create($this->prepareData($request));
    }

    public function updateSocialMedia(Request $request, SocialMedia $socialMedia)
    {
        return $socialMedia->update($this->prepareData($request, $socialMedia));
    }

    public function deleteSocialMedia(SocialMedia $socialMedia): void
    {
        $socialMedia->activities()->delete();
        $socialMedia->update(['deleted_by' => Auth::id()]);
        $socialMedia->delete();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }

    // public function getSocialMediaAssoc()
    // {
    //     return self::query()->where('status', self::STATUS_ACTIVE)->pluck('name', 'id');
    // }
}
