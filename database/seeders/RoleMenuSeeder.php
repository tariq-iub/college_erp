<?php
namespace Database\Seeders;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Illuminate\Database\Seeder;
class RoleMenuSeeder extends Seeder {
 public function run():void{
  $all=Menu::pluck('id');
  Role::where('slug','super-admin')->first()?->menus()->sync($all);
  Role::where('slug','administrator')->first()?->menus()->sync($all);
  $ids=Menu::whereIn('slug',['dashboard','finance','payment-vouchers'])->pluck('id');
  Role::where('slug','finance-officer')->first()?->menus()->sync($ids);
  Role::where('slug','auditor')->first()?->menus()->sync(Menu::whereIn('slug',['dashboard','reports','activity-logs','administration'])->pluck('id'));
  Role::where('slug','report-viewer')->first()?->menus()->sync(Menu::whereIn('slug',['dashboard','reports'])->pluck('id'));
 }}
