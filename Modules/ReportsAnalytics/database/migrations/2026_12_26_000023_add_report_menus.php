<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    /**
     * Two permissions that are not shown in the sidebar. The existing Reports menu opens the list of
     * reports only, so roles that already have it do not gain student or financial details.
     */
    public function up(): void
    {
        // MenuSeeder creates the Reports menu, so a new installation does not have it yet.
        $parent = Menu::where('slug', 'reports')->value('id');
        $academic = $this->menu('academic-reports', 'Academic Reports', 10, $parent);
        $financial = $this->menu('financial-reports', 'Financial Reports', 20, $parent);

        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching(array_filter([$parent, $academic, $financial])));
        Role::where('slug', 'finance-officer')->first()?->menus()->syncWithoutDetaching(array_filter([$parent, $financial]));

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Menu::withTrashed()->whereIn('slug', ['academic-reports', 'financial-reports'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });

        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, int $sort, ?int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => null, 'route_pattern' => $slug.'.*',
            'route_parameters' => null, 'icon' => 'bi-lock', 'sort_order' => $sort, 'is_active' => true, 'is_visible' => false,
        ])->id;
    }
};
