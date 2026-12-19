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

class Reaction extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $guarded = [];

    public const ICON_TYPE_FONT = 1;
    public const ICON_TYPE_SVG = 2;

    public const ICON_TYPE_LIST = [
        self::ICON_TYPE_FONT => 'Font Icon',
        self::ICON_TYPE_SVG => 'SVG Icon',
    ];

    protected function casts(): array
    {
        return [
            'status' => CommonStatus::class,
        ];
    }

    final public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }

    public function getReactionList(Request $request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = self::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return $query->orderByDesc('id')->paginate(
            min(max((int) $request->input('per_page', GlobalConstants::DEFAULT_PAGINATION), 1), 100),
        )->withQueryString();
    }

    private function prepareData(Request $request, ?self $reaction = null): array
    {
        $data = [
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
            'icon' => $request->input('icon'),
            'svg_icon' => $request->input('svg_icon'),
            'icon_type' => $request->input('icon_type'),
            'status' => $request->input('status'),
        ];
        $data[$reaction ? 'updated_by' : 'created_by'] = Auth::id();

        return $data;
    }

    final public function storeReaction(Request $request): self
    {
        return self::query()->create($this->prepareData($request));
    }

    final public function updateReaction(Request $request, self $reaction): bool
    {
        return $reaction->update($this->prepareData($request, $reaction));
    }

    final public function deleteReaction(self $reaction): void
    {
        $reaction->update(['deleted_by' => Auth::id()]);
        $reaction->delete();
    }

    public function createdBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
