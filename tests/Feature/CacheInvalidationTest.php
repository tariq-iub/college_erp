<?php
namespace Tests\Feature;

use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Modules\IdentityAccess\Services\AuthorizationService;
use Modules\IdentityAccess\Services\RbacCacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CacheInvalidationTest extends TestCase
{
 use RefreshDatabase;

 public function test_role_menu_change_takes_effect_without_relogin():void{
  $u=User::factory()->create();$r=Role::create(['name'=>'Finance','slug'=>'finance','is_active'=>true]);
  $m=Menu::create(['name'=>'Payment Vouchers','slug'=>'payment-vouchers','route_pattern'=>'finance.payment-vouchers.*','is_active'=>true,'is_visible'=>true]);
  $r->menus()->attach($m);$u->roles()->attach($r);
  $auth=app(AuthorizationService::class);$this->assertTrue($auth->canAccessRoute($u,'finance.payment-vouchers.index'));
  $r->menus()->detach($m);app(RbacCacheService::class)->forgetRole($r);
  $this->assertFalse($auth->canAccessRoute($u,'finance.payment-vouchers.index'));
 }
}
