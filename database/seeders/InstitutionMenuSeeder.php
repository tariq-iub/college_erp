<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;

class InstitutionMenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::withTrashed()->firstOrCreate(['slug' => 'institutions'], [
            'name' => 'Institutions', 'route_name' => 'institutions.index',
            'route_pattern' => 'institutions.*', 'icon' => 'bi-building',
            'sort_order' => 15, 'is_active' => true, 'is_visible' => true,
        ]);
    }
}

