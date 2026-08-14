<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(UserPolicy::class)]
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'office_id',
        'role_id',
        'province_id',
        'district_id',
        'lgu_id',
        'first_name',
        'middle_name',
        'last_name',
        'position',
        'username',
        'email',
        'password',
        'status',
        'last_login_at',
        'last_login_ip',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'status' => AccountStatus::class,
            'password' => 'hashed',
        ];
    }

    /* <------------------------------------------- Relationships ------------------------------/> */

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(Lgu::class);
    }

    public function directPermissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'permission_user'
        )->withTimestamps();
    }

    public function createdUsers(): HasMany
    {
        return $this->hasMany(
            User::class,
            'created_by'
        );
    }

    public function updatedUsers(): HasMany
    {
        return $this->hasMany(
            User::class,
            'updated_by'
        );
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /* <------------------------------------------- Name helpers ------------------------------/> */

    public function getFullNameAttribute(): string
    {
        return collect([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])
            ->filter()
            ->implode(' ');
    }

    /* <------------------------------------------- Account helpers ------------------------------/> */

    public function isActive(): bool
    {
        return $this->status === AccountStatus::ACTIVE;
    }

    /* <------------------------------------------- Role helpers ------------------------------/> */

    public function hasRole(UserRole|string $role): bool
    {
        $slug = $role instanceof UserRole
            ? $role->value
            : $role;

        return $this->role?->slug === $slug;
    }

    public function isAdministrator(): bool
    {
        return $this->hasRole(
            UserRole::ADMINISTRATOR
        );
    }

    public function isProjectManager(): bool
    {
        return $this->hasRole(
            UserRole::PROJECT_MANAGER
        );
    }

    public function isLguPersonnel(): bool
    {
        return $this->hasRole(
            UserRole::LGU_PERSONNEL
        );
    }

    /* <------------------------------------------- Permission helpers ------------------------------/> */

    public function hasPermission(string $permission): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        $hasRolePermission = $this->role()
            ->where('is_active', true)
            ->whereHas('permissions', function ($query) use ($permission) {
                $query
                    ->where('slug', $permission)
                    ->where('is_active', true);
            })
            ->exists();

        if ($hasRolePermission) {
            return true;
        }

        return $this->directPermissions()
            ->where('slug', $permission)
            ->where('is_active', true)
            ->exists();
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /* <------------------------------------------- LGU scope ------------------------------/> */

    public function canAccessLgu(int $lguId): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if ($this->isAdministrator()) {
            return true;
        }

        if ($this->isLguPersonnel()) {
            return (int) $this->lgu_id === $lguId;
        }

        /*
         * Project Manager access is project-assignment based,
         * not automatically granted to an entire LGU.
         *
         * Project-specific scope will be added with the
         * Project model in Phase 3.
         */
        return false;
    }
}