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
        $admissions = Menu::withTrashed()->firstOrCreate(['slug' => 'admissions'], [
            'name' => 'Admissions', 'icon' => 'bi-person-lines-fill', 'sort_order' => 18,
            'is_active' => true, 'is_visible' => true,
        ]);
        $menu = Menu::withTrashed()->firstOrCreate(['slug' => 'students'], [
            'parent_id' => $admissions->id,
            'name' => 'Students',
            'route_name' => 'students.index',
            'route_pattern' => 'students.*',
            'icon' => 'bi-people',
            'sort_order' => 18,
            'is_active' => true,
            'is_visible' => true,
        ]);
        if (! $admissions->trashed() && $menu->parent_id !== $admissions->id) {
            $menu->update(['parent_id' => $admissions->id]);
            app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
        }
        if (in_array($menu->route_name, ['students.wizard.create', 'students.wizard.index'], true)) {
            $menu->update(['route_name' => 'students.index', 'route_pattern' => 'students.*']);
        }
    }
}
