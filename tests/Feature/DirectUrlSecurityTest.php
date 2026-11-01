<?php
namespace Tests\Feature;

use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class DirectUrlSecurityTest extends TestCase
{
 use RefreshDatabase;

 public function test_direct_url_without_menu_permission_returns_403_and_is_logged():void{
  $user=User::factory()->create();
  $role=Role::create(['name'=>'Report Viewer','slug'=>'report-viewer','is_active'=>true]);
  $reports=Menu::create(['name'=>'Reports','slug'=>'reports','route_name'=>'reports.index','route_pattern'=>'reports.*','is_active'=>true,'is_visible'=>true]);
  $role->menus()->attach($reports);$user->roles()->attach($role);
  $this->actingAs($user)->get('/admin/users')->assertForbidden();
  $this->assertDatabaseHas('activity_log',['event'=>'unauthorized_access_attempt','causer_id'=>$user->id]);
 }

 public function test_authorized_named_route_returns_200():void{
  $user=User::factory()->create();$role=Role::create(['name'=>'Report Viewer','slug'=>'report-viewer','is_active'=>true]);
  $menu=Menu::create(['name'=>'Reports','slug'=>'reports','route_name'=>'reports.index','route_pattern'=>'reports.*','is_active'=>true,'is_visible'=>true]);
  $role->menus()->attach($menu);$user->roles()->attach($role);
  $this->actingAs($user)->get('/reports')->assertOk();
 }
}
