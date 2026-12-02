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
        foreach ([
            ['academic-sessions', 'Sessions', 'sessions', 'bi-calendar3', 20],
            ['session-programs', 'Affiliated Programs', 'session-programs', 'bi-journal-check', 50],
        ] as [$slug, $name, $route, $icon, $sort]) {
            $menu = Menu::withTrashed()->firstOrCreate(['slug' => $slug], ['parent_id' => $academics->id, 'name' => $name, 'route_name' => "$route.index", 'route_pattern' => "$route.*", 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true]);
            if ($slug === 'academic-sessions' && $menu->parent_id !== $academics->id) {
                $menu->update(['parent_id' => $academics->id]);
            }
            $menu->update(['name' => $name, 'sort_order' => $sort]);
        }
        $programs = Menu::withTrashed()->firstOrCreate(['slug' => 'academic-programs'], [
            'parent_id' => $academics->id, 'name' => 'Programs',
            'route_name' => 'academics.programs.index', 'route_pattern' => 'academics.programs.*',
            'icon' => 'bi-book', 'sort_order' => 40, 'is_active' => true, 'is_visible' => true,
        ]);
        if ($programs->parent_id !== $academics->id) {
            $programs->update(['parent_id' => $academics->id]);
        }
        $programs->update(['sort_order' => 40]);
    }
}
