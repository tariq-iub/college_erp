<?php

namespace Modules\IdentityAccess\Services;

use App\Contracts\DemoRoleAccess;
use App\Models\User;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use RuntimeException;

class DemoRoleService implements DemoRoleAccess
{
    public function clearCache(): void
    {
        app(RbacCacheService::class)->forgetAll();
    }

    public function assign(int $userId, string $slug, string $name): void
    {
        $user = User::findOrFail($userId);
        if ($slug === config('rbac.super_admin_slug') || $user->roles()->withTrashed()->where('slug', '!=', $slug)->exists()) {
            throw new RuntimeException("Refusing to replace existing access for {$user->email}.");
        }

        $role = Role::firstOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        if (! $role->is_active || $role->name !== $name) {
            throw new RuntimeException("Check the existing role before seeding: {$slug}");
        }

        $menus = match ($slug) {
            'administrator' => Menu::where('slug', 'not like', 'student-portal-%'),
            'student' => Menu::where('slug', 'like', 'student-portal-%'),
            'admission-manager' => Menu::whereIn('slug', ['dashboard', 'admissions', 'admission-inquiries', 'students', 'student-registration']),
            'accounts-officer' => Menu::whereIn('slug', [
                'dashboard', 'finance', 'finance-overview', 'banks', 'student-ledgers', 'challans',
                'vendors', 'expense-management', 'bank-reconciliation', 'reports', 'financial-reports',
            ]),
            'teacher' => Menu::whereIn('slug', ['dashboard', 'my-classes', 'my-payslips', 'my-leave']),
            'employee' => Menu::whereIn('slug', ['dashboard', 'my-payslips', 'my-leave']),
        };
        $role->menus()->syncWithoutDetaching($menus->pluck('id'));
        $user->roles()->sync([$role->id]);
    }
}
