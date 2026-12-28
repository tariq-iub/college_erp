<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_views_and_role_priority(): void
    {
        $this->withoutExceptionHandling();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertViewIs('dashboards.default');
        $roles = DB::table('roles')->pluck('id', 'slug');
        $user = User::factory()->create();
        $user->roles()->sync([$roles['administrator'], $roles['super-admin']]);
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertViewIs('dashboards.super-admin');
        foreach (['admin' => 'administrator', 'admissions' => 'admission-manager', 'accounts' => 'accounts-officer',
            'teacher' => 'teacher', 'student' => 'student', 'employee' => 'employee'] as $alias => $role) {
            $demo = User::whereEmail($alias.'@campusone.edu.pk')->sole();
            $this->actingAs($demo)->get('/dashboard')->assertOk()->assertViewIs('dashboards.'.$role);
        }
        $unlinked = User::factory()->create();
        $unlinked->roles()->attach($roles['student']);
        $this->actingAs($unlinked)->get('/student/dashboard')->assertOk()->assertSee('not linked yet');
    }
}
