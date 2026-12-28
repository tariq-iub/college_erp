<?php

namespace Modules\IdentityAccess\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\IdentityAccess\Contracts\LoginAccounts;
use Modules\IdentityAccess\Models\Role;

class LoginAccountService implements LoginAccounts
{
    public function __construct(private readonly AuditService $audit) {}

    public function roleOptions(array $slugs): array
    {
        $names = Role::whereIn('slug', $slugs)->where('is_active', true)->pluck('name', 'slug')->all();

        return array_replace(array_intersect_key(array_flip($slugs), $names), $names);
    }

    public function emailInUse(string $email): bool
    {
        return User::withTrashed()->where('email', $email)->exists();
    }

    public function create(string $name, string $email, string $password, string $role): int
    {
        return DB::transaction(function () use ($name, $email, $password, $role) {
            if ($this->emailInUse($email)) {
                throw ValidationException::withMessages(['email' => 'An account already uses this email address.']);
            }
            // Super Administrator access is only granted from Administration.
            $assigned = $role === config('rbac.super_admin_slug') ? null : Role::where('slug', $role)->where('is_active', true)->first();
            if (! $assigned) {
                throw ValidationException::withMessages(['role' => 'This role cannot be assigned.']);
            }

            // The User model hashes the password.
            $user = new User(['name' => $name, 'email' => $email, 'password' => $password, 'is_active' => true]);
            $user->forceFill(['email_verified_at' => now()])->save();
            $user->roles()->attach($assigned);
            $this->audit->log('user_created', 'User created.', $user, ['roles' => [$assigned->id]]);
            $this->audit->log('role_assigned_to_user', 'Role assigned to user.', $user, ['role_id' => $assigned->id]);

            return $user->id;
        });
    }
}
