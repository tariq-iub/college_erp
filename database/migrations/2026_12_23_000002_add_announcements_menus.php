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
        $administration = Menu::withTrashed()->firstOrCreate(['slug' => 'administration'], [
            'name' => 'Administration',
            'icon' => 'bi-shield-lock',
            'sort_order' => 90,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $adminMenu = Menu::withTrashed()->where('slug', 'announcements')->first();
        if ($adminMenu?->trashed()) {
            $adminMenu->restore();
        }

        $adminMenu = Menu::updateOrCreate(['slug' => 'announcements'], [
            'parent_id' => $administration->id,
            'name' => 'News & Announcements',
            'route_name' => 'admin.announcements.index',
            'route_pattern' => 'admin.announcements.*',
            'route_parameters' => null,
            'icon' => 'bi-megaphone',
            'sort_order' => 57,
            'is_active' => true,
            'is_visible' => true,
        ]);

        Role::query()
            ->whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([$adminMenu->id]));

        $studentApps = Menu::withTrashed()->firstOrCreate(['slug' => 'student-portal-apps'], [
            'name' => 'My Apps',
            'icon' => 'bi-grid',
            'sort_order' => 20,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $studentMenu = Menu::withTrashed()->where('slug', 'student-portal-announcements')->first();
        if ($studentMenu?->trashed()) {
            $studentMenu->restore();
        }

        $studentMenu = Menu::updateOrCreate(['slug' => 'student-portal-announcements'], [
            'parent_id' => $studentApps->parent_id ?? $studentApps->id,
            'name' => 'News & Announcements',
            'route_name' => 'student.announcements.index',
            'route_pattern' => 'student.announcements.*',
            'route_parameters' => null,
            'icon' => 'bi-megaphone',
            'sort_order' => 70,
            'is_active' => true,
            'is_visible' => true,
        ]);

        Role::query()
            ->where('slug', 'student')
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([$studentMenu->id]));

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        foreach (['announcements', 'student-portal-announcements'] as $slug) {
            $menu = Menu::withTrashed()->where('slug', $slug)->first();

            if ($menu) {
                DB::table('menu_role')->where('menu_id', $menu->id)->delete();
                $menu->forceDelete();
            }
        }

        app(RbacCacheService::class)->forgetAll();
    }
};
