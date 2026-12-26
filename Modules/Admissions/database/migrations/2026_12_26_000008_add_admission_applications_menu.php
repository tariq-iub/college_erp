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

        $menu = Menu::withTrashed()->where('slug', 'admission-applications')->first();
        if ($menu?->trashed()) {
            $menu->restore();
        }

        $menu = Menu::updateOrCreate(['slug' => 'admission-applications'], [
            'parent_id' => $admissions->id,
            'name' => 'Admission Applications',
            'route_name' => 'admission-applications.index',
            'route_pattern' => 'admission-applications.*',
            'route_parameters' => null,
            'icon' => 'bi-file-earmark-person',
            'sort_order' => 15,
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
        $menu = Menu::withTrashed()->where('slug', 'admission-applications')->first();

        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }

        app(RbacCacheService::class)->forgetAll();
    }
};
