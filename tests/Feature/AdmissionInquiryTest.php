<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademicsMenuSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\DataLibrary\Models\ProgramLevel;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AdmissionInquiryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function fixtures(): array
    {
        $level = ProgramLevel::create(['name' => 'Undergraduate']);
        $session = AcademicSession::create([
            'name' => 'Academic Year 2026',
            'code' => 'AY-2026',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
            'is_current' => true,
            'is_active' => true,
        ]);
        $programA = CatalogProgram::create(['title' => 'BS Computer Science', 'code' => 'BSCS', 'program_level_id' => $level->id, 'is_active' => true]);
        $programB = CatalogProgram::create(['title' => 'BBA', 'code' => 'BBA', 'program_level_id' => $level->id, 'is_active' => true]);
        $programC = CatalogProgram::create(['title' => 'BS Physics', 'code' => 'BSPH', 'program_level_id' => $level->id, 'is_active' => true]);

        SessionProgram::create(['academic_session_id' => $session->id, 'program_id' => $programA->id, 'allowed_seats' => 50, 'is_active' => true]);
        SessionProgram::create(['academic_session_id' => $session->id, 'program_id' => $programB->id, 'allowed_seats' => 50, 'is_active' => true]);

        return [$session, $programA, $programB, $programC];
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'student_name' => 'Muhammad Ali',
            'father_name' => 'Ahmed Ali',
            'cnic' => '31303-1234567-1',
            'contact_number' => '0300-1234567',
            'email' => 'ali@example.com',
            'address' => 'Lahore, Punjab',
            'programs' => [],
        ], $overrides);
    }

    public function test_create_form_shows_only_current_session_programs_and_masks(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA, $programB, $programC] = $this->fixtures();

        $response = $this->get(route('admission-inquiries.create'))->assertOk();

        $response->assertSee('Academic Year 2026 (AY-2026)')
            ->assertSee('BS Computer Science')
            ->assertSee('BBA')
            ->assertDontSee('BS Physics')
            ->assertSee('data-mask="cnic"', false)
            ->assertSee('data-mask="phone"', false)
            ->assertSee('31303-1234567-1')
            ->assertSee('0300-1234567')
            ->assertSee('Student Name <span class="text-danger">*</span>', false)
            ->assertSee('Interested Programs <span class="text-danger">*</span>', false);
    }

    public function test_store_validates_required_fields_and_exact_formats(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA] = $this->fixtures();

        $this->post(route('admission-inquiries.store'), $this->payload([
            'student_name' => '',
            'father_name' => '',
            'cnic' => '3130312345671',
            'contact_number' => '03001234567x',
            'programs' => [],
        ]))->assertSessionHasErrors(['student_name', 'father_name', 'cnic', 'contact_number', 'programs']);

        $this->post(route('admission-inquiries.store'), $this->payload(['cnic' => '3130-1234567-1']))
            ->assertSessionHasErrors('cnic');
        $this->post(route('admission-inquiries.store'), $this->payload(['contact_number' => '0300-12345678']))
            ->assertSessionHasErrors('contact_number');
        $this->post(route('admission-inquiries.store'), $this->payload(['programs' => [$programA->id, 999999]]))
            ->assertSessionHasErrors('programs.1');
    }

    public function test_store_saves_active_session_and_syncs_multiple_programs(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA, $programB, $programC] = $this->fixtures();

        $response = $this->post(route('admission-inquiries.store'), $this->payload([
            'contact_number' => '03001234567',
            'programs' => [$programA->id, $programB->id],
        ]));

        $inquiry = AdmissionInquiry::firstOrFail();
        $response->assertRedirect(route('admission-inquiries.show', $inquiry));
        $this->assertSame($session->id, $inquiry->session_id);
        $this->assertEqualsCanonicalizing([$programA->id, $programB->id], $inquiry->programs()->pluck('programs.id')->all());
        $this->assertDatabaseHas('admission_inquiry_program', ['admission_inquiry_id' => $inquiry->id, 'program_id' => $programA->id]);
        $this->assertNull($inquiry->deleted_at);

        $this->get(route('admission-inquiries.show', $inquiry))->assertOk()
            ->assertSee('Muhammad Ali')
            ->assertSee('Academic Year 2026')
            ->assertSee('BS Computer Science')
            ->assertSee('BBA');

        $this->get(route('admission-inquiries.edit', $inquiry))->assertOk()
            ->assertSee('value="'.$programA->id.'"', false)
            ->assertSee('value="'.$programB->id.'"', false)
            ->assertDontSee('value="'.$programC->id.'"', false);
    }

    public function test_store_rejects_program_not_registered_under_active_session(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA, $programB, $programC] = $this->fixtures();

        $this->post(route('admission-inquiries.store'), $this->payload(['programs' => [$programA->id, $programC->id]]))
            ->assertSessionHasErrors('programs');
        $this->assertDatabaseCount('admission_inquiries', 0);
    }

    public function test_update_syncs_selected_programs_and_preserves_session(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA, $programB, $programC] = $this->fixtures();

        $this->post(route('admission-inquiries.store'), $this->payload(['programs' => [$programA->id]]))->assertRedirect();
        $inquiry = AdmissionInquiry::firstOrFail();

        $this->put(route('admission-inquiries.update', $inquiry), $this->payload([
            'student_name' => 'Updated Student',
            'cnic' => '41303-7654321-3',
            'contact_number' => '0321-7654321',
            'programs' => [$programB->id],
        ]))->assertRedirect(route('admission-inquiries.show', $inquiry));

        $inquiry->refresh();
        $this->assertSame('Updated Student', $inquiry->student_name);
        $this->assertSame('41303-7654321-3', $inquiry->cnic);
        $this->assertSame('0321-7654321', $inquiry->contact_number);
        $this->assertSame($session->id, $inquiry->session_id);
        $this->assertSame([$programB->id], $inquiry->programs()->pluck('programs.id')->all());
        $this->assertDatabaseMissing('admission_inquiry_program', ['admission_inquiry_id' => $inquiry->id, 'program_id' => $programA->id]);
    }

    public function test_index_filters_by_session_and_program_and_has_no_delete_action(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA, $programB, $programC] = $this->fixtures();

        $pastSession = AcademicSession::create([
            'name' => 'Academic Year 2025', 'code' => 'AY-2025',
            'start_date' => '2025-09-01', 'end_date' => '2026-06-30',
            'is_current' => false, 'is_active' => true,
        ]);
        SessionProgram::create(['academic_session_id' => $pastSession->id, 'program_id' => $programC->id, 'allowed_seats' => 40, 'is_active' => true]);

        $this->post(route('admission-inquiries.store'), $this->payload([
            'student_name' => 'Current Applicant',
            'programs' => [$programA->id, $programB->id],
        ]))->assertRedirect();

        $past = AdmissionInquiry::create([
            'session_id' => $pastSession->id,
            'student_name' => 'Past Applicant',
            'father_name' => 'Old Father',
            'cnic' => '41303-1111111-1',
            'contact_number' => '0311-1111111',
        ]);
        $past->programs()->sync([$programC->id]);

        $this->get(route('admission-inquiries.index'))->assertOk()
            ->assertSee('Current Applicant')
            ->assertSee('Past Applicant')
            ->assertDontSee('Delete Admission Inquiry')
            ->assertDontSee('data-confirm-delete');

        $this->get(route('admission-inquiries.index', ['session_id' => $pastSession->id]))->assertOk()
            ->assertSee('Past Applicant')
            ->assertDontSee('Current Applicant');

        $this->get(route('admission-inquiries.index', ['program_id' => $programB->id]))->assertOk()
            ->assertSee('Current Applicant')
            ->assertDontSee('Past Applicant');
    }

    public function test_model_uses_soft_deletes_and_no_destroy_route_is_exposed(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs($this->admin());
        [$session, $programA] = $this->fixtures();

        $this->assertFalse(Route::has('admission-inquiries.destroy'));

        $this->post(route('admission-inquiries.store'), $this->payload(['programs' => [$programA->id]]))->assertRedirect();
        $inquiry = AdmissionInquiry::firstOrFail();
        $inquiry->delete();

        $this->assertSoftDeleted('admission_inquiries', ['id' => $inquiry->id]);
    }

    public function test_users_without_menu_access_cannot_access_inquiries(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs(User::factory()->create());

        $this->get(route('admission-inquiries.index'))->assertForbidden();
    }

    public function test_admission_inquiries_menu_is_registered_under_admissions(): void
    {
        $this->seed(MenuSeeder::class);

        $menu = Menu::where('slug', 'admission-inquiries')->firstOrFail();
        $this->assertSame('Admission Inquiries', $menu->name);
        $this->assertSame('admission-inquiries.index', $menu->route_name);
        $this->assertSame('admission-inquiries.*', $menu->route_pattern);
        $this->assertSame('admissions', $menu->parent->slug);
    }
}
