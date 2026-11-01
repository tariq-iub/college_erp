<?php
namespace Tests\Feature;
use Modules\IdentityAccess\Models\Role;use App\Models\User;use Illuminate\Foundation\Testing\RefreshDatabase;use Tests\TestCase;
class SuperAdminSafetyTest extends TestCase {
 use RefreshDatabase;
 public function test_super_admin_bypasses_menu_checks():void{
  $u=User::factory()->create();$r=Role::create(['name'=>'Super Administrator','slug'=>'super-admin','is_active'=>true]);$u->roles()->attach($r);
  $this->assertTrue($u->canAccessRoute('anything.anywhere'));
 }
}
