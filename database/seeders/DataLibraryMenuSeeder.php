<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;

class DataLibraryMenuSeeder extends Seeder
{
    public function run(): void
    {
        $library = Menu::withTrashed()->firstOrCreate(['slug' => 'data-library'], [
            'name' => 'Data Library', 'icon' => 'bi-collection', 'sort_order' => 14,
            'is_active' => true, 'is_visible' => true,
        ]);
        if ($library->trashed()) return;

        foreach ([
            ['institutions', 'Institutions', 'institutions', 'bi-building'],
            ['universities', 'University Listing', 'universities', 'bi-building'],
            ['academic-program-levels', 'Program Levels', 'academics.levels', 'bi-layers'],
            ['academic-faculties', 'Faculties', 'academics.faculties', 'bi-diagram-3'],
            ['academic-fee-heads', 'Fee Heads', 'academics.fee-heads', 'bi-tags'],
            ['academic-fee-templates', 'Fee Templates', 'academics.fee-templates', 'bi-receipt'],
        ] as $index => [$slug, $name, $route, $icon]) {
            $menu = Menu::withTrashed()->firstOrCreate(['slug' => $slug], [
                'parent_id' => $library->id, 'name' => $name,
                'route_name' => "$route.index", 'route_pattern' => "$route.*",
                'icon' => $icon, 'sort_order' => ($index + 1) * 10,
                'is_active' => true, 'is_visible' => true,
            ]);
            if ($menu->parent_id !== $library->id) {
                $menu->update(['parent_id' => $library->id]);
            }
        }
    }
}
