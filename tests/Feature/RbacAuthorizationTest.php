<?php
namespace Tests\Feature;

use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Modules\IdentityAccess\Services\AuthorizationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
 use RefreshDatabase;

 public function test_multi_role_menu_union_has_no_duplicates():void{
  $u=User::factory()->create();$a=Role::create(['name'=>'A','slug'=>'a','is_active'=>true]);$b=Role::create(['name'=>'B','slug'=>'b','is_active'=>true]);
  $m=[];foreach(range(1,5) as $i)$m[$i]=Menu::create(['name'=>"M$i",'slug'=>"m$i",'route_pattern'=>"x.$i.*",'is_active'=>true,'is_visible'=>true]);
  $a->menus()->sync([$m[1]->id,$m[2]->id,$m[3]->id]);$b->menus()->sync([$m[3]->id,$m[4]->id,$m[5]->id]);$u->roles()->sync([$a->id,$b->id]);
  $ids=app(AuthorizationService::class)->getEffectiveMenuIds($u);
  $this->assertCount(5,$ids);$this->assertSame($ids,array_values(array_unique($ids)));
 }

 public function test_inactive_role_contributes_zero_permissions():void{
  $u=User::factory()->create();$r=Role::create(['name'=>'Inactive','slug'=>'inactive','is_active'=>false]);$m=Menu::create(['name'=>'Reports','slug'=>'reports','route_pattern'=>'reports.*','is_active'=>true,'is_visible'=>true]);
  $r->menus()->attach($m);$u->roles()->attach($r);
  $this->assertFalse($u->canAccessRoute('reports.index'));
 }

 public function test_inactive_menu_denies_access():void{
  $u=User::factory()->create();$r=Role::create(['name'=>'Role','slug'=>'role','is_active'=>true]);$m=Menu::create(['name'=>'Reports','slug'=>'reports','route_pattern'=>'reports.*','is_active'=>false,'is_visible'=>true]);
  $r->menus()->attach($m);$u->roles()->attach($r);
  $this->assertFalse($u->canAccessRoute('reports.index'));
 }

 public function test_hidden_active_menu_can_authorize_direct_route():void{
  $u=User::factory()->create();$r=Role::create(['name'=>'Role','slug'=>'role','is_active'=>true]);$m=Menu::create(['name'=>'Hidden API','slug'=>'hidden-api','route_pattern'=>'reports.*','is_active'=>true,'is_visible'=>false]);
  $r->menus()->attach($m);$u->roles()->attach($r);
  $this->assertTrue($u->canAccessRoute('reports.index'));
 }
}
