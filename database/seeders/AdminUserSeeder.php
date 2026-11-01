<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\IdentityAccess\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('AdminUserSeeder skipped outside local/testing.');

            return;
        }
        $password = config('rbac.initial_admin.password');
        if (! $password) {
            $this->command?->warn('INITIAL_ADMIN_PASSWORD is empty; development administrator not created.');

            return;
        }
        $user = User::updateOrCreate(
            ['email' => config('rbac.initial_admin.email')],
            [
                'name' => config('rbac.initial_admin.name'),
                'password' => Hash::make($password),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        if ($role = Role::where('slug', config('rbac.super_admin_slug'))->first()) {
            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
