<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    public function up(): void
    {
        $academics = Menu::withTrashed()->firstOrCreate(['slug' => 'academics'], ['name' => 'Academics', 'icon' => 'bi-mortarboard', 'sort_order' => 15, 'is_active' => true, 'is_visible' => true]);
        $apps = Menu::withTrashed()->firstOrCreate(['slug' => 'student-portal-apps'], ['name' => 'My Apps', 'icon' => 'bi-grid', 'sort_order' => 20, 'is_active' => true, 'is_visible' => true]);
        $staff = [
            $this->menu('certificates', 'Certificates', 'certificates.issued', 'bi-award', 150, $academics->id),
            $this->menu('student-clearance', 'Clearance and ID Cards', 'certificates.students', 'bi-person-badge', 160, $academics->id),
            $this->menu('certificate-types', 'Certificate Types', 'certificates.types', 'bi-file-earmark-text', 170, $academics->id),
        ];
        $portal = $this->menu('student-portal-certificates', 'Certificates', 'student.certificates', 'bi-award', 8, $apps->id);

        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($staff));
        Role::where('slug', 'student')->first()?->menus()->syncWithoutDetaching([$portal]);

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Menu::withTrashed()->whereIn('slug', ['certificates', 'student-clearance', 'certificate-types', 'student-portal-certificates'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });

        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => "{$route}.index", 'route_pattern' => "{$route}.*",
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
