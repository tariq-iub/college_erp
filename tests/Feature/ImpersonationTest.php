<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class ImpersonationTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $slug): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'is_active' => true]);
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);
        return $user;
    }

    public function test_super_admin_can_take_and_leave_without_target_menu_permissions(): void
    {
        $this->seed(MenuSeeder::class);
        $admin = $this->userWithRole(config('rbac.super_admin_slug'));
        $target = $this->userWithRole('staff');
        $otherAdmin = $this->userWithRole(config('rbac.super_admin_slug'));
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()
            ->assertSee('Impersonate '.$target->name)
            ->assertDontSee('Impersonate '.$otherAdmin->name)
            ->assertDontSee('Impersonate '.$admin->name);

        $this->get(route('impersonate', $target->id))->assertRedirect(route('my-account.show'));
        $this->assertAuthenticatedAs($target);
        $this->get(route('my-account.show'))->assertOk()->assertSee('Return to Parent');
        $this->get(route('impersonate', $otherAdmin->id))->assertForbidden();
        $this->get(route('impersonate.leave'))->assertRedirect(route('admin.users.index'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('my-account.show'))->assertOk()->assertDontSee('Return to Parent');
    }

    public function test_non_admin_is_denied_even_with_users_directory_access(): void
    {
        $this->seed(MenuSeeder::class);
        $staff = $this->userWithRole('staff');
        $staff->roles->first()->menus()->attach(Menu::where('slug', 'users')->firstOrFail());
        $target = User::factory()->create(['is_active' => true]);
        $this->actingAs($staff)->get(route('admin.users.index'))->assertOk()->assertDontSee('Impersonate '.$target->name);
        $this->get(route('impersonate', $target->id))->assertForbidden();
        $this->assertAuthenticatedAs($staff);
        $this->get(route('impersonate.leave'))->assertForbidden();
    }

    public function test_super_admin_cannot_impersonate_self_other_super_admin_or_inactive_users(): void
    {
        $admin = $this->userWithRole(config('rbac.super_admin_slug'));
        $otherAdmin = $this->userWithRole(config('rbac.super_admin_slug'));
        $inactive = User::factory()->create(['is_active' => false]);
        $deleted = User::factory()->create(['is_active' => true]);
        $deleted->delete();
        $this->actingAs($admin)->get(route('impersonate', $admin->id))->assertForbidden();
        foreach ([$otherAdmin, $inactive] as $target) {
            $this->get(route('impersonate', $target->id));
            $this->assertAuthenticatedAs($admin);
            $this->assertFalse(app('impersonate')->isImpersonating());
        }
        $this->get(route('impersonate', $deleted->id))->assertNotFound();
    }
}
