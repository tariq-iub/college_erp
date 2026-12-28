<?php
namespace Database\Seeders;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Illuminate\Database\Seeder;
class RoleMenuSeeder extends Seeder {
 public function run():void{
  $all=Menu::where('slug','not like','student-portal-%')->pluck('id');
  Role::where('slug','super-admin')->first()?->menus()->syncWithoutDetaching($all);
  Role::where('slug','administrator')->first()?->menus()->syncWithoutDetaching($all);
  $ids=Menu::whereIn('slug',['dashboard','finance','finance-overview','banks','student-ledgers','challans','vendors','expense-management','bank-reconciliation','reports','financial-reports'])->pluck('id');
  Role::where('slug','finance-officer')->first()?->menus()->syncWithoutDetaching($ids);
  Role::where('slug','auditor')->first()?->menus()->syncWithoutDetaching(Menu::whereIn('slug',['dashboard','reports','activity-logs','administration'])->pluck('id'));
  Role::where('slug','report-viewer')->first()?->menus()->syncWithoutDetaching(Menu::whereIn('slug',['dashboard','reports'])->pluck('id'));
  Role::where('slug','employee')->first()?->menus()->syncWithoutDetaching(Menu::whereIn('slug',['dashboard','my-payslips','my-leave'])->pluck('id'));
  Role::where('slug','student')->first()?->menus()->sync(Menu::where('slug','like','student-portal-%')->pluck('id'));
  app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
 }}
