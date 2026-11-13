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
        $institutions = Menu::where('slug', 'institutions')->first();
        if ($institutions) {
            $institutions->fill(['parent_id' => $academics->id, 'sort_order' => 0]);
            if ($institutions->isDirty()) {
                $institutions->save();
            }
        }
        Menu::withTrashed()->firstOrCreate(['slug' => 'universities'], ['parent_id' => $academics->id, 'name' => 'University Listing', 'route_name' => 'universities.index', 'route_pattern' => 'universities.*', 'icon' => 'bi-building', 'sort_order' => 10, 'is_active' => true, 'is_visible' => true]);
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
            ['academic-fee-heads', 'Fee Heads', 'fee-heads', 'bi-tags'],
            ['academic-fee-templates', 'Fee Templates', 'fee-templates', 'bi-receipt'],
        ] as $index => [$slug, $name, $route, $icon]) {
            Menu::withTrashed()->firstOrCreate(['slug' => $slug], ['parent_id' => $manage->id, 'name' => $name, 'route_name' => "academics.$route.index", 'route_pattern' => "academics.$route.*", 'icon' => $icon, 'sort_order' => ($index + 1) * 10, 'is_active' => true, 'is_visible' => true]);
        }
    }
}
