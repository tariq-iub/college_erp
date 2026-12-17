<?php

namespace App\Models;

use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\AuthorizationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasMedia;
use Lab404\Impersonate\Models\Impersonate;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasMedia, Impersonate;

    public function student() { return $this->hasOne(\Modules\Admissions\Models\Student::class); }

    public function canImpersonate(): bool
    {
        return $this->hasRole(config('rbac.super_admin_slug')) && ! app('impersonate')->isImpersonating();
    }

    public function canBeImpersonated(): bool
    {
        if (! $this->is_active || $this->trashed() || (auth()->check() && (string) auth()->id() === (string) $this->getKey())) {
            return false;
        }

        $slug = config('rbac.super_admin_slug');
        return $this->relationLoaded('roles')
            ? ! $this->roles->contains('slug', $slug)
            : ! $this->roles()->where('roles.slug', $slug)->exists();
    }

    public function avatarUrl(): string
    {
        return $this->media->sortByDesc('id')->first()?->url ?: asset('assets/img/user.jpg');
    }

    protected $fillable = ['name', 'email', 'password', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function activeRoles(): BelongsToMany
    {
        return $this->roles()->where('roles.is_active', true);
    }

    public function hasRole(string $slug): bool
    {
        return app(AuthorizationService::class)->hasRole($this, $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return app(AuthorizationService::class)->hasAnyRole($this, $slugs);
    }

    public function hasAllRoles(array $slugs): bool
    {
        return app(AuthorizationService::class)->hasAllRoles($this, $slugs);
    }

    public function accessibleMenus()
    {
        return app(AuthorizationService::class)->getEffectiveMenus($this);
    }

    public function canAccessMenu(string $slug): bool
    {
        return app(AuthorizationService::class)->canAccessMenu($this, $slug);
    }

    public function canAccessRoute(string $routeName): bool
    {
        return app(AuthorizationService::class)->canAccessRoute($this, $routeName);
    }
}
