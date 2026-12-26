<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    private const MENUS = [
        'semester-fees' => ['Semester Fees', 'finance.semester-fees', 'bi-calendar3', 32],
        'semester-billing' => ['Semester Billing', 'finance.semester-billing', 'bi-receipt', 34],
        'fee-clearance' => ['Fee Clearance', 'finance.clearance', 'bi-shield-check', 45],
    ];

    public function up(): void
    {
        $finance = Menu::withTrashed()->firstOrCreate(['slug' => 'finance'], [
            'name' => 'Finance',
            'route_name' => 'finance.index',
            'route_pattern' => 'finance.index',
            'icon' => 'bi-cash-stack',
            'sort_order' => 20,
            'is_active' => true,
            'is_visible' => true,
        ]);
        $ids = [];
        foreach (self::MENUS as $slug => [$name, $route, $icon, $sort]) {
            Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();
            $ids[] = Menu::updateOrCreate(['slug' => $slug], [
                'parent_id' => $finance->id,
                'name' => $name,
                'route_name' => $route.'.index',
                'route_pattern' => $route.'.*',
                'route_parameters' => null,
                'icon' => $icon,
                'sort_order' => $sort,
                'is_active' => true,
                'is_visible' => true,
            ])->id;
        }

        Role::query()
            ->whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($ids));

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Menu::withTrashed()->whereIn('slug', array_keys(self::MENUS))->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });

        app(RbacCacheService::class)->forgetAll();
    }
};
