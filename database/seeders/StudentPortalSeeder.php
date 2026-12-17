<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

class StudentPortalSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student', 'description' => 'Student self-service access.', 'is_active' => true]);
        $role->menus()->sync(Menu::where('slug', 'like', 'student-portal-%')->pluck('id'));
        app(RbacCacheService::class)->forgetAll();
    }
}
