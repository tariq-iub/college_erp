<?php
namespace Database\Seeders;
use Modules\IdentityAccess\Models\Menu;
use Illuminate\Database\Seeder;
class MenuSeeder extends Seeder {
 public function run():void{
  $dashboard=Menu::updateOrCreate(['slug'=>'dashboard'],['name'=>'Dashboard','route_name'=>'dashboard','route_pattern'=>'dashboard','icon'=>'bi-grid-1x2','sort_order'=>10,'is_active'=>true,'is_visible'=>true]);
  $finance=Menu::updateOrCreate(['slug'=>'finance'],['name'=>'Finance','route_name'=>'finance.index','route_pattern'=>'finance.index','icon'=>'bi-cash-stack','sort_order'=>20,'is_active'=>true,'is_visible'=>true]);
  Menu::updateOrCreate(['slug'=>'payment-vouchers'],['parent_id'=>$finance->id,'name'=>'Payment Vouchers','route_name'=>'finance.payment-vouchers.index','route_pattern'=>'finance.payment-vouchers.*','icon'=>'bi-receipt','sort_order'=>10,'is_active'=>true,'is_visible'=>true]);
  Menu::updateOrCreate(['slug'=>'reports'],['name'=>'Reports','route_name'=>'reports.index','route_pattern'=>'reports.*','icon'=>'bi-bar-chart','sort_order'=>30,'is_active'=>true,'is_visible'=>true]);
  $admin=Menu::updateOrCreate(['slug'=>'administration'],['name'=>'Administration','icon'=>'bi-shield-lock','sort_order'=>90,'is_active'=>true,'is_visible'=>true]);
  foreach([
   ['users','Users','admin.users.index','admin.users.*','bi-people',10],
   ['roles','Roles','admin.roles.index','admin.roles.*','bi-person-badge',20],
   ['menus','Menus','admin.menus.index','admin.menus.*','bi-list-nested',30],
   ['activity-logs','Activity Logs','admin.activity-logs.index','admin.activity-logs.*','bi-clock-history',40],
  ] as [$slug,$name,$route,$pattern,$icon,$sort]) Menu::updateOrCreate(['slug'=>$slug],['parent_id'=>$admin->id,'name'=>$name,'route_name'=>$route,'route_pattern'=>$pattern,'icon'=>$icon,'sort_order'=>$sort,'is_active'=>true,'is_visible'=>true]);
 }}
