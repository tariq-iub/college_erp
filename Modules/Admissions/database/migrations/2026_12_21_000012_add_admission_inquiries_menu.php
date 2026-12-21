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
        $admissions = Menu::withTrashed()->firstOrCreate(['slug' => 'admissions'], [
            'name' => 'Admissions',
            'icon' => 'bi-person-lines-fill',
            'sort_order' => 18,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $menu = Menu::withTrashed()->where('slug', 'admission-inquiries')->first();
        if ($menu?->trashed()) {
            $menu->restore();
        }

        $menu = Menu::updateOrCreate(['slug' => 'admission-inquiries'], [
            'parent_id' => $admissions->id,
            'name' => 'Admission Inquiries',
            'route_name' => 'admission-inquiries.index',
            'route_pattern' => 'admission-inquiries.*',
            'route_parameters' => null,
            'icon' => 'bi-clipboard-check',
            'sort_order' => 30,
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
        $menu = Menu::withTrashed()->where('slug', 'admission-inquiries')->first();

        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }

        app(RbacCacheService::class)->forgetAll();
    }
};
