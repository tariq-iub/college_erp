<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;
class AcademicsMenuSeeder extends Seeder
{
    public function run(): void
    {
        $academics = Menu::withTrashed()->firstOrCreate(['slug' => 'academics'], ['name' => 'Academics', 'icon' => 'bi-mortarboard', 'sort_order' => 15, 'is_active' => true, 'is_visible' => true]);
        if ($academics->trashed()) return;
        $manage = Menu::withTrashed()->firstOrCreate(['slug' => 'manage-programs'], ['parent_id' => $academics->id, 'name' => 'Manage Programs', 'icon' => 'bi-journal-bookmark', 'sort_order' => 20, 'is_active' => true, 'is_visible' => true]);
        foreach ([
            ['academic-sessions', 'Academic Sessions', 'sessions', 'bi-calendar3', 40],
            ['session-programs', 'Session Programs', 'session-programs', 'bi-journal-check', 50],
        ] as [$slug, $name, $route, $icon, $sort]) {
            $menu = Menu::withTrashed()->firstOrCreate(['slug' => $slug], ['parent_id' => $academics->id, 'name' => $name, 'route_name' => "$route.index", 'route_pattern' => "$route.*", 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true]);
            if ($slug === 'academic-sessions' && $menu->parent_id !== $academics->id) {
                $menu->update(['parent_id' => $academics->id]);
            }
        }
        if ($manage->trashed()) return;
        foreach ([
            ['academic-programs', 'Programs', 'programs', 'bi-book'],
            ['academic-program-levels', 'Program Levels', 'levels', 'bi-layers'],
            ['academic-faculties', 'Faculties', 'faculties', 'bi-diagram-3'],
        ] as $index => [$slug, $name, $route, $icon]) {
            Menu::withTrashed()->firstOrCreate(['slug' => $slug], ['parent_id' => $manage->id, 'name' => $name, 'route_name' => "academics.$route.index", 'route_pattern' => "academics.$route.*", 'icon' => $icon, 'sort_order' => ($index + 1) * 10, 'is_active' => true, 'is_visible' => true]);
        }
    }
}
