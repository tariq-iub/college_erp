<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SuccessAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_success_uses_shared_sweetalert_and_preserves_errors(): void
    {
        $role = Role::create(['name' => 'Super Admin', 'slug' => config('rbac.super_admin_slug'), 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $message = 'Saved </script><script>evil()</script>';

        $this->actingAs($user)->withSession(['success' => $message, 'error' => 'Example error'])
            ->get(route('admin.roles.index'))->assertOk()
            ->assertSee('assets/plugins/sweetalert2/sweetalert2.all.min.js')
            ->assertSee('Swal.fire', false)
            ->assertSee('Example error')
            ->assertDontSee('alert-success', false)
            ->assertDontSee('</script><script>evil()</script>', false);
    }

    public function test_authentication_status_uses_sweetalert(): void
    {
        $this->withSession(['status' => 'Password reset complete.'])->get(route('login'))->assertOk()
            ->assertSee('assets/plugins/sweetalert2/sweetalert2.all.min.js')
            ->assertSee('Password reset complete.')
            ->assertDontSee('alert-success', false);
    }

    public function test_sweetalert_is_not_loaded_without_a_success(): void
    {
        $this->get(route('login'))->assertOk()->assertDontSee('sweetalert2.all.min.js');
    }
}
