<?php

namespace App\Models;

use App\Enum\CommonStatus;
use App\Manager\Constants\GlobalConstants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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


    public function getRoleList(Request $request, array|null $columns = null)
    {
        $query = self::query();
        if ($columns) {
            $query->select($columns);
        }
        if ($request->input('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }
        if ($request->input('order_by_column')) {
            $direction = $request->input('order_by', 'asc');
            $query->orderBy($request->input('order_by_column', 'id'), $direction);
        } else {
            $query->orderByDesc('id');
        }
        return $query->paginate($request->input('per_page', GlobalConstants::DEFAULT_PAGINATION));
    }


    private function prepareData(Request $request, Role $role = null): array
    {
        $data = [
            'name' => $request->input('name'),
            'status' => $request->input('status'),
        ];
        if ($role) {
            $data['updated_by'] = Auth::id();
        } else {
            $data['created_by'] = Auth::id();
        }
        return $data;
    }

    final public function storeRole(Request $request): Model
    {
        return self::query()->create($this->prepareData($request));
    }

    public function updateRole(Request $request, Role $role)
    {
        return $role->update($this->prepareData($request, $role));
    }

    public function deleteRole(Role $role): void
    {
        // $role->activities()->delete();
        $role->permissions()->detach();
        DB::table('model_has_roles')->where('role_id', $role->id)->delete();
        $role->update(['deleted_by' => Auth::id()]);
        $role->delete();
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

    public function getRoleListForRolePermissionManagement(Request $request)
    {

        return self::query()->withCount('permissions')->orderBy('name')
            ->paginate($request->input('per_page', GlobalConstants::DEFAULT_PAGINATION));
    }
}