<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MyAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_requires_authentication_and_does_not_require_admin_menu_access(): void
    {
        $this->get(route('my-account.show'))->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('my-account.show'))->assertOk()
            ->assertSee('My Account')->assertSee(route('my-account.show'))
            ->assertDontSee('Update Role Access')->assertDontSee('View User Activities');
    }

    public function test_profile_only_updates_own_name_and_ignores_email_and_other_fields(): void
    {
        $user = User::factory()->create(['name' => 'Original', 'email' => 'original@example.test']);
        $other = User::factory()->create(['name' => 'Other']);
        $this->actingAs($user)->put(route('my-account.profile'), ['name' => 'Updated Name', 'email' => 'changed@example.test', 'is_active' => 0, 'id' => $other->id])->assertRedirect(route('my-account.show'))->assertSessionHasNoErrors();
        $this->assertSame('Updated Name', $user->fresh()->name);
        $this->assertSame('original@example.test', $user->fresh()->email);
        $this->assertTrue($user->fresh()->is_active);
        $this->assertSame('Other', $other->fresh()->name);
        $this->put(route('my-account.profile'), ['name' => ''])->assertSessionHasErrorsIn('profile', ['name']);
    }

    public function test_password_requires_current_password_and_confirmation(): void
    {
        $user = User::factory()->create(['password' => Hash::make('OriginalPassword123!')]);
        $this->actingAs($user)->put(route('my-account.password'), ['current_password' => 'wrong', 'password' => 'UpdatedPassword123!', 'password_confirmation' => 'UpdatedPassword123!'])->assertSessionHasErrorsIn('password', ['current_password']);
        $this->assertTrue(Hash::check('OriginalPassword123!', $user->fresh()->password));
        $this->put(route('my-account.password'), ['current_password' => 'OriginalPassword123!', 'password' => 'UpdatedPassword123!', 'password_confirmation' => 'different'])->assertSessionHasErrorsIn('password', ['password']);
        $this->put(route('my-account.password'), ['current_password' => 'OriginalPassword123!', 'password' => 'UpdatedPassword123!', 'password_confirmation' => 'UpdatedPassword123!'])->assertRedirect(route('my-account.show'))->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('UpdatedPassword123!', $user->fresh()->password));
    }

    public function test_avatar_is_validated_replaced_and_scoped_to_authenticated_user(): void
    {
        Storage::fake('media');
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->put(route('my-account.avatar'), ['avatar' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf')])->assertSessionHasErrorsIn('avatar', ['avatar']);
        $this->put(route('my-account.avatar'), ['avatar' => UploadedFile::fake()->image('first.jpg'), 'user_id' => $other->id])->assertRedirect(route('my-account.show'));
        $first = $user->media()->firstOrFail();
        Storage::disk('media')->assertExists($first->file_name);
        $this->assertSame(0, $other->media()->count());
        $this->put(route('my-account.avatar'), ['avatar' => UploadedFile::fake()->image('second.png')])->assertRedirect(route('my-account.show'));
        Storage::disk('media')->assertMissing($first->file_name);
        $this->assertSame(1, $user->media()->count());
        $this->get(route('my-account.show'))->assertOk()->assertSee($user->fresh()->avatarUrl());
    }
}
