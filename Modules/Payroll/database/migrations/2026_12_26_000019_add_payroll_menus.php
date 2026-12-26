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
        $hr = Menu::withTrashed()->firstOrCreate(['slug' => 'faculty-hr'], ['name' => 'Faculty and HR', 'icon' => 'bi-person-workspace', 'sort_order' => 25, 'is_active' => true, 'is_visible' => true]);
        $menus = [
            $this->menu('payroll', 'Payroll', 'payroll.runs', 'bi-cash-coin', 40, $hr->id),
            $this->menu('salary-structures', 'Employee Salaries', 'payroll.salaries', 'bi-wallet2', 50, $hr->id),
            // Not shown in the sidebar. It lets a role approve and pay payroll, apart from preparing it.
            $this->menu('payroll-approval', 'Approve and Pay Payroll', 'payroll.approval', 'bi-lock', 60, $hr->id, false),
        ];
        $own = $this->menu('my-payslips', 'My Payslips', 'payroll.my', 'bi-receipt', 13, null);

        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([...$menus, $own]));
        Role::where('slug', 'teacher')->first()?->menus()->syncWithoutDetaching([$own]);

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Menu::withTrashed()->whereIn('slug', ['payroll', 'salary-structures', 'payroll-approval', 'my-payslips'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });

        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, ?int $parentId, bool $visible = true): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => $visible ? "{$route}.index" : null, 'route_pattern' => "{$route}.*",
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => $visible,
        ])->id;
    }
};
