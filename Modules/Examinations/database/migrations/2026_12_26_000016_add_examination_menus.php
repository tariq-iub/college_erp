<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    private const SLUGS = ['exams', 'exam-publication', 'grade-schemes', 'transcripts', 'examinations'];

    public function up(): void
    {
        $parent = $this->menu('examinations', 'Examinations', null, 'bi-award', 17, null);
        $menus = [
            $parent,
            $this->menu('exams', 'Exams', 'exams', 'bi-clipboard-check', 10, $parent),
            $this->menu('transcripts', 'Transcripts', 'transcripts', 'bi-file-earmark-text', 20, $parent),
            $this->menu('grade-schemes', 'Grade Schemes', 'schemes', 'bi-sliders', 30, $parent),
            // Not shown in the sidebar. It lets a role publish results, apart from entering marks.
            $this->menu('exam-publication', 'Publish Results', 'publication', 'bi-lock', 40, $parent, false),
        ];

        Role::query()
            ->whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))
            ->get()
            ->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($menus));

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        foreach (self::SLUGS as $slug) {
            $menu = Menu::withTrashed()->where('slug', $slug)->first();
            if (! $menu) continue;
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }

        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, ?string $route, string $icon, int $sort, ?int $parentId, bool $visible = true): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name,
            'route_name' => $route && $visible ? "examinations.{$route}.index" : null, 'route_pattern' => $route ? "examinations.{$route}.*" : null,
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => $visible,
        ])->id;
    }
};
