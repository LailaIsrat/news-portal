<?php

namespace App\Models;

use App\Enum\CommonStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Models\Role;

class RoleExtended extends Role
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $guarded = [];
    final public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }

    public const ROLE_SUPER_ADMIN = 'Super Admin';

    public const ROLE_EDITOR_IN_CHIEF = 'Editor in Chief';

    public const ROLE_EDITOR = 'Editor';

    public const ROLE_REPORTER = 'Reporter';

    public const ROLE_ADVERTISEMENT_MANAGER = 'Advertisement Manager';

    public const ROLE_MODERATOR = 'Moderator';

    public const ROLE_SEO_MANAGER = 'SEO Manager';

    public const ROLE_PUBLIC_USER = 'Public User';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_EDITOR_IN_CHIEF,
        self::ROLE_EDITOR,
        self::ROLE_REPORTER,
        self::ROLE_ADVERTISEMENT_MANAGER,
        self::ROLE_MODERATOR,
        self::ROLE_SEO_MANAGER,
        self::ROLE_PUBLIC_USER,
    ];

    protected function casts(): array
    {
        return [
            'status' => CommonStatus::class,
        ];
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
}
