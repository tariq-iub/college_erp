<?php

namespace Modules\IdentityAccess\Services;

use Modules\IdentityAccess\Models\Role;
use App\Models\User;

class SuperAdminGuard
{
    public function isSuperAdmin(User $user): bool
    {
        return $user->roles()->where('roles.slug', config('rbac.super_admin_slug'))->exists();
    }

    public function activeSuperAdminCount(): int
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->where('roles.slug', config('rbac.super_admin_slug'))->where('roles.is_active', true))
            ->count();
    }

    public function assertUserMayLoseSuperAdmin(User $user): void
    {
        if ($this->isSuperAdmin($user) && $user->is_active && $this->activeSuperAdminCount() <= 1) {
            abort(422, 'This operation would remove the last active Super Administrator.');
        }
    }

    public function assertRoleMayChange(Role $role): void
    {
        if ($role->slug === config('rbac.super_admin_slug')) {
            abort(422, 'The Super Administrator role cannot be deactivated or deleted.');
        }
    }
}
