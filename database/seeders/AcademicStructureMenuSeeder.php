<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;
class AcademicStructureMenuSeeder extends Seeder {
 public function run(): void
 {
  $menu = Menu::withTrashed()->firstOrCreate(['slug'=>'academic-structure'],['name'=>'Academic Structure','route_name'=>'academic-structure.index','route_pattern'=>'academic-structure.*','icon'=>'bi-calendar3','sort_order'=>17,'is_active'=>true,'is_visible'=>true]);
  if ($menu->name === 'Academic structure') {
   $menu->update(['name' => 'Academic Structure']);
  }
 }
}
