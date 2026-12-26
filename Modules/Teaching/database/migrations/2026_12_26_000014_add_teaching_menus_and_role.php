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
            $this->menu('class-allocation', 'Class Allocation', 'teaching.classes', 'bi-person-video3', 90, $academics->id),
            $this->menu('timetable', 'Timetable', 'teaching.timetable', 'bi-calendar3', 100, $academics->id),
        ];
        $classes = $this->menu('my-classes', 'My Classes', 'teaching.my', 'bi-easel', 12, null);
        $portal = $this->menu('student-portal-classes', 'My Classes', 'student.classes', 'bi-easel', 5, $apps->id);

        Role::query()
            ->whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([...$staff, $classes]));
        $teacher = Role::firstOrCreate(['slug' => 'teacher'], ['name' => 'Teacher', 'description' => 'Teaches the classes allocated to the linked employee.', 'is_active' => true]);
        $teacher->menus()->syncWithoutDetaching([$classes]);
        Role::where('slug', 'student')->first()?->menus()->syncWithoutDetaching([$portal]);

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        // The Teacher role is kept, because users may have it.
        Menu::withTrashed()->whereIn('slug', ['class-allocation', 'timetable', 'my-classes', 'student-portal-classes'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });

        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, ?int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => $route.'.index', 'route_pattern' => $route.'.*',
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
