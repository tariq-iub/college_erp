<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::withTrashed()->firstOrCreate(['slug' => 'students'], [
            'name' => 'Students',
            'route_name' => 'students.wizard.create',
            'route_pattern' => 'students.wizard.*',
            'icon' => 'bi-people',
            'sort_order' => 18,
            'is_active' => true,
            'is_visible' => true,
        ]);
    }
}
