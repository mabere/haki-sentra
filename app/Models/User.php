<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role', 'phone', 'avatar', 'photo', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @var array<int, string>|null */
    protected ?array $cachedRoleSlugs = null;

    protected static ?bool $hasRoleTables = null;

    /**
     * Get the user's photo URL if available.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }

        if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }

        return null;
    }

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
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            if (!$user->role || !Schema::hasTable('roles') || !Schema::hasTable('role_user')) {
                return;
            }

            $roleId = Role::where('slug', $user->role)->value('id');
            if ($roleId) {
                $user->roles()->syncWithoutDetaching([$roleId]);
            }
        });
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    protected static function roleTablesExist(): bool
    {
        if (static::$hasRoleTables === null) {
            static::$hasRoleTables = Schema::hasTable('roles') && Schema::hasTable('role_user');
        }

        return static::$hasRoleTables;
    }

    /**
     * Return all role slugs assigned to this user (pivot roles with fallback to legacy role column).
     *
     * @return array<int, string>
     */
    public function roleSlugs(): array
    {
        if ($this->cachedRoleSlugs !== null) {
            return $this->cachedRoleSlugs;
        }

        if (static::roleTablesExist()) {
            $slugs = $this->relationLoaded('roles')
                ? $this->roles->pluck('slug')->all()
                : $this->roles()->pluck('slug')->all();

            if (!empty($slugs)) {
                return $this->cachedRoleSlugs = array_values(array_unique($slugs));
            }
        }

        return $this->cachedRoleSlugs = ($this->role ? [$this->role] : []);
    }

    /**
     * Return the highest-priority role slug for dashboard/display defaults.
     */
    public function primaryRole(): string
    {
        $slugs = $this->roleSlugs();

        foreach (Role::PRIORITY_ORDER as $prioritySlug) {
            if (in_array($prioritySlug, $slugs, true)) {
                return $prioritySlug;
            }
        }

        return $slugs[0] ?? ($this->role ?: 'dosen');
    }

    public function hasRole(string $slug): bool
    {
        return in_array($slug, $this->roleSlugs(), true);
    }

    /**
     * @param  array<int, string>  $slugs
     */
    public function hasAnyRole(array $slugs): bool
    {
        return count(array_intersect($this->roleSlugs(), $slugs)) > 0;
    }

    /**
     * Sync many-to-many roles and keep the legacy users.role column synchronized with highest priority.
     *
     * @param  array<int, string>  $slugs
     */
    public function syncRoles(array $slugs): void
    {
        $cleanSlugs = array_values(array_unique(array_filter($slugs)));
        $roles = Role::whereIn('slug', $cleanSlugs)->get();

        $this->roles()->sync($roles->pluck('id')->all());
        $this->unsetRelation('roles');
        $this->cachedRoleSlugs = null;

        $primary = $this->primaryRole();
        if ($this->role !== $primary) {
            $this->forceFill(['role' => $primary])->save();
        }
    }

    public function isDosen(): bool
    {
        return $this->hasRole('dosen');
    }

    public function isVerifikator(): bool
    {
        return $this->hasRole('verifikator');
    }

    public function isAdminLppm(): bool
    {
        return $this->hasRole('admin_lppm');
    }

    public function isPimpinan(): bool
    {
        return $this->hasRole('pimpinan');
    }

    public function lecturer()
    {
        return $this->hasOne(Lecturer::class);
    }

    public function publications()
    {
        return $this->hasMany(Publication::class);
    }

    public function intellectualProperties()
    {
        return $this->hasMany(IntellectualProperty::class);
    }

    public function communityServices()
    {
        return $this->hasMany(CommunityService::class);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
