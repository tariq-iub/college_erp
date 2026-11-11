<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;
class AffiliationProgramsMenuSeeder extends Seeder {
 public function run(): void
 {
  $menu = Menu::withTrashed()->firstOrCreate(['slug'=>'affiliation-programs'], ['name'=>'Affiliation Programs','route_name'=>'affiliation-programs.index','route_pattern'=>'affiliation-programs.*','icon'=>'bi-mortarboard','sort_order'=>16,'is_active'=>true,'is_visible'=>true]);
  if ($menu->name === 'Affiliation programs') {
   $menu->update(['name' => 'Affiliation Programs']);
  }
 }
}
