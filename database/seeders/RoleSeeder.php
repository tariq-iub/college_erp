<?php
namespace Database\Seeders;
use Modules\IdentityAccess\Models\Role;
use Illuminate\Database\Seeder;
class RoleSeeder extends Seeder {
 public function run():void{
  foreach([
   ['Super Administrator','super-admin','Full emergency/technical access.'],
   ['Administrator','administrator','Manages users, roles, menus and logs.'],
   ['Finance Officer','finance-officer','Finance operational access.'],
   ['Auditor','auditor','Read-only audit/reporting access.'],
   ['Report Viewer','report-viewer','Reports access.'],
   ['Student','student','Student self-service access.'],
   ['Employee','employee','Employee self-service access.'],
  ] as [$name,$slug,$description]) Role::updateOrCreate(['slug'=>$slug],compact('name','slug','description')+['is_active'=>true]);
 }}
