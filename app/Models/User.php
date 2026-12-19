<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enum\UserStatus;
use App\Manager\Constants\GlobalConstants;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

// #[Fillable(['name', 'email', 'status', 'created_by', 'updated_by', 'deleted_by', 'password'])]
#[Fillable(['name', 'email', 'status', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes, LogsActivity;
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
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
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }
    public function getUserListWithRoles(Request $request, array|null $columns = null)
    {
        $query = self::query()->with('roles');
        // ->where('status', '=', UserStatus::ACTIVE)
        // ->where('id', '!=', auth()->id());
        if ($columns) {
            $query->select($columns);
        }
        if ($request->input('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }
        if ($request->input('email')) {
            $query->where('email', 'like', '%' . $request->input('email') . '%');
        }

        if ($request->input('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->input('role')));
        }
        if ($request->input('order_by_column')) {
            $direction = $request->input('order_by', 'asc');
            $query->orderBy($request->input('order_by_column', 'id'), $direction);
        } else {
            $query->orderByDesc('id');
        }
        return $query->paginate($request->input('per_page', GlobalConstants::DEFAULT_PAGINATION));
    }
}
