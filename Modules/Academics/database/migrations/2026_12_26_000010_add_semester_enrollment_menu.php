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
        $academics = Menu::withTrashed()->firstOrCreate(['slug' => 'academics'], [
            'name' => 'Academics',
            'icon' => 'bi-mortarboard',
            'sort_order' => 15,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $menu = Menu::withTrashed()->where('slug', 'student-semesters')->first();
        if ($menu?->trashed()) {
            $menu->restore();
        }

        $menu = Menu::updateOrCreate(['slug' => 'student-semesters'], [
            'parent_id' => $academics->id,
            'name' => 'Semester Enrollment',
            'route_name' => 'student-semesters.index',
            'route_pattern' => 'student-semesters.*',
            'route_parameters' => null,
            'icon' => 'bi-people',
            'sort_order' => 80,
            'is_active' => true,
            'is_visible' => true,
        ]);

        Role::query()
            ->whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([$menu->id]));

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        $menu = Menu::withTrashed()->where('slug', 'student-semesters')->first();

        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }

        app(RbacCacheService::class)->forgetAll();
    }
};
