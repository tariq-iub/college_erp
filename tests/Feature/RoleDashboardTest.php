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

    public function test_empty_dashboards_render_and_money_follows_access(): void
    {
        $this->seed(DatabaseSeeder::class);
        $see = ['super-admin' => true, 'administrator' => true, 'accounts-officer' => true, 'admission-manager' => false, 'teacher' => false, 'employee' => false, 'student' => false];
        foreach ($see as $role => $money) {
            // The student page needs a linked profile, which the demo account has.
            $user = $role === 'student' ? User::whereEmail('student@campusone.edu.pk')->sole() : $this->person($role);
            $page = $this->actingAs($user)->get('/dashboard')->assertOk()->assertViewIs('dashboards.'.$role)->assertSee('dash-calendar', false)->assertDontSee('cdn.', false)->assertDontSee('mail configuration')->assertDontSee('SMTP');
            $money ? $page->assertSee('Revenue Statistics')->assertSee('<span class="dash-currency">PKR</span>', false) : $page->assertDontSee('Revenue Statistics')->assertDontSee('Net Receivables');
            $this->assertSame(! in_array($role, ['accounts-officer', 'admission-manager'], true), str_contains($page->getContent(), 'Attendance Data Ready'), $role);
        }
    }

    public function test_the_month_of_a_widget_can_be_chosen(): void
    {
        $this->travelTo('2026-12-29 10:00:00');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs($this->person('employee'));
        $month = fn (string $query, string $widget) => $this->get('/dashboard'.$query)->assertOk()->viewData($widget)['month'];
        $this->assertSame('November 2026', $month('?staff=2026-11', 'staffAttendance'));
        // Attendance has no future months, while the calendar does.
        $this->assertSame('December 2026', $month('?staff=2027-02', 'staffAttendance'));
        $this->assertSame('February 2027', $month('?calendar=2027-02', 'calendar'));
        foreach (['?calendar=2026-13', '?calendar[]=2026-11', '?calendar=%3Cscript%3E'] as $invalid) {
            $this->assertSame('December 2026', $month($invalid, 'calendar'));
        }
    }

    public function test_more_students_do_not_add_queries(): void
    {
        $this->seed([DatabaseSeeder::class, DemoSeeder::class]);
        $this->actingAs($this->person('super-admin'));
        $count = function () {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/dashboard')->assertOk();

            return count(DB::getQueryLog());
        };
        $count();
        $before = $count();
        for ($i = 0; $i < 20; $i++) {
            DB::table('students')->insert(['first_name' => 'S'.$i, 'last_name' => 'T', 'father_name' => 'F', 'cnic' => sprintf('99999-%07d-1', $i), 'dob' => '2005-01-01', 'gender' => 'Male', 'is_active' => '1', 'status' => 'active']);
        }
        $this->assertSame($before, $count());
    }

    private function person(string $role): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(DB::table('roles')->where('slug', $role)->value('id'));

        return $user;
    }
}
