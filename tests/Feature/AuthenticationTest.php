<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_builds_an_email_with_a_valid_sender(): void
    {
        config(['mail.default' => 'array', 'mail.from.address' => 'noreply@example.test', 'mail.from.name' => 'College ERP']);
        $user = User::factory()->create(['email' => 'student@example.test']);

        $this->from(route('password.request'))->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))->assertSessionHas('status');

        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $email = $messages->first()->getOriginalMessage();
        $this->assertSame('noreply@example.test', $email->getFrom()[0]->getAddress());
        $this->assertSame($user->email, $email->getTo()[0]->getAddress());
        $this->assertStringContainsString('Reset Password', $email->getSubject());
    }

    public function test_active_user_can_sign_in_and_login_is_audited_once(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-For-Testing-123!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('activity_log', 1);
        $this->assertDatabaseHas('activity_log', [
            'event' => 'login',
            'description' => 'User logged in.',
            'causer_type' => User::class,
            'causer_id' => $user->id,
        ]);
    }
}
