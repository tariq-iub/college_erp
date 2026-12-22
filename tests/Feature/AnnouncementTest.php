<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function seedBase(): void
    {
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
    }

    private function adminUser(string $role = 'administrator'): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('slug', $role)->firstOrFail());

        return $user;
    }

    private function studentUser(Student $student): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('slug', 'student')->firstOrFail());
        $student->user_id = $user->id;
        $student->save();

        return $user;
    }

    private function enrollment(Student $student, AcademicSession $session, CatalogProgram $program, string $roll): void
    {
        $sessionProgram = SessionProgram::firstOrCreate(
            ['academic_session_id' => $session->id, 'program_id' => $program->id],
            ['is_active' => true]
        );

        ProgramEnrollment::create([
            'student_id' => $student->id,
            'session_program_id' => $sessionProgram->id,
            'college_roll_number' => $roll,
            'enrollment_date' => now(),
            'status' => 'active',
        ]);
    }

    private function basePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Mid-Term Examination Schedule',
            'type' => 'news',
            'message' => "The mid-term examinations begin next week.\nPlease check the attached schedule.",
            'session_id' => '',
            'program_id' => '',
            'student_ids' => [],
            'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'expires_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_can_target_audience_with_cascading_endpoints_and_review_announcement(): void
    {
        $this->seedBase();
        $admin = $this->adminUser();
        $session = AcademicSession::orderBy('id')->firstOrFail();
        $program = CatalogProgram::orderBy('id')->firstOrFail();
        $student = Student::orderBy('id')->firstOrFail();
        $this->enrollment($student, $session, $program, 'ANN-001');

        $this->actingAs($admin)->get(route('admin.announcements.create'))->assertOk()
            ->assertSee('Allowed formats: JPG, JPEG, PNG, PDF (Max size: 2 MB)')
            ->assertSee('type="file"', false)
            ->assertSee('accept=".jpg,.jpeg,.png,.pdf"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('2 * 1024 * 1024', false);

        $this->actingAs($admin)
            ->getJson(route('admin.announcements.programs', ['session_id' => $session->id]))
            ->assertOk()
            ->assertJsonFragment(['id' => (int) $program->id, 'title' => $program->title]);

        $this->actingAs($admin)
            ->getJson(route('admin.announcements.students', ['session_id' => $session->id, 'program_id' => $program->id]))
            ->assertOk()
            ->assertJsonFragment(['id' => (int) $student->id]);

        Storage::fake('media');

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'session_id' => (string) $session->id,
            'program_id' => (string) $program->id,
            'student_ids' => [(string) $student->id],
            'attachment' => UploadedFile::fake()->create('schedule.pdf', 500, 'application/pdf'),
        ]));

        $response->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseHas('announcements', [
            'title' => 'Mid-Term Examination Schedule',
            'type' => 'news',
            'target_type' => 'students',
            'session_id' => $session->id,
            'program_id' => $program->id,
            'created_by' => $admin->id,
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('announcement_student', [
            'announcement_id' => Announcement::firstOrFail()->id,
            'student_id' => $student->id,
        ]);

        $announcement = Announcement::firstOrFail();
        $media = $announcement->getFirstMedia('attachments');
        $this->assertNotNull($media);
        $this->assertSame('attachments', $media->collection_name);
        Storage::disk('media')->assertExists($media->file_name);

        $this->actingAs($admin)->get(route('admin.announcements.index'))->assertOk()
            ->assertSee('Announcement Directory')
            ->assertSee('Mid-Term Examination Schedule')
            ->assertSee('Specific Students (1)')
            ->assertSee('View Attachment')
            ->assertSee('modal-lg', false);

        $this->actingAs($admin)->get(route('admin.announcements.show', $announcement))->assertOk()
            ->assertSee('Mid-Term Examination Schedule')
            ->assertSee('Please check the attached schedule.')
            ->assertSee('View Attachment');

        $this->actingAs($admin)->get(route('admin.announcements.edit', $announcement))->assertOk()
            ->assertSee('Update Announcement')
            ->assertSee(trim($student->first_name . ' ' . $student->last_name));

        $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), $this->basePayload([
            'title' => 'Updated Examination Notice',
            'type' => 'notice',
            'remove_attachment' => '1',
        ]))->assertRedirect(route('admin.announcements.index'));

        $announcement->refresh();
        $this->assertSame('Updated Examination Notice', $announcement->title);
        $this->assertSame('all', $announcement->target_type);
        $this->assertNull($announcement->session_id);
        $this->assertNull($announcement->program_id);
        $this->assertNull($announcement->getFirstMedia('attachments'));
        $this->assertDatabaseMissing('announcement_student', ['announcement_id' => $announcement->id]);

        $this->actingAs($admin)->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertSoftDeleted('announcements', ['id' => $announcement->id]);
    }

    public function test_attachment_and_targeting_validation_rules_are_enforced(): void
    {
        $this->seedBase();
        $admin = $this->adminUser();
        $session = AcademicSession::orderBy('id')->firstOrFail();
        $program = CatalogProgram::orderBy('id')->firstOrFail();
        $student = Student::orderBy('id')->firstOrFail();
        $this->enrollment($student, $session, $program, 'ANN-002');

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'title' => '',
            'message' => '',
            'attachment' => UploadedFile::fake()->create('oversize.pdf', 2049, 'application/pdf'),
        ]))->assertSessionHasErrors(['title', 'message', 'attachment']);

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'attachment' => UploadedFile::fake()->create('script.exe', 10, 'application/octet-stream'),
        ]))->assertSessionHasErrors(['attachment']);

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'program_id' => (string) $program->id,
        ]))->assertSessionHasErrors(['program_id']);

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'student_ids' => [(string) $student->id],
        ]))->assertSessionHasErrors(['student_ids']);

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->basePayload([
            'published_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'expires_at' => now()->format('Y-m-d\TH:i'),
        ]))->assertSessionHasErrors(['expires_at']);
    }

    public function test_student_visibility_scoping_read_tracking_and_dashboard_popup(): void
    {
        $this->seedBase();
        $students = Student::orderBy('id')->take(2)->get();
        $studentOne = $students[0];
        $studentTwo = $students[1];
        $userOne = $this->studentUser($studentOne);
        $userTwo = $this->studentUser($studentTwo);

        $sessionA = AcademicSession::create(['name' => 'Spring 2026', 'code' => 'SP26', 'start_date' => now()->subMonth(), 'end_date' => now()->addMonths(6), 'is_active' => true]);
        $sessionB = AcademicSession::create(['name' => 'Autumn 2026', 'code' => 'AU26', 'start_date' => now()->subMonth(), 'end_date' => now()->addMonths(6), 'is_active' => true]);
        $programA = CatalogProgram::orderBy('id')->firstOrFail();
        $programB = CatalogProgram::orderBy('id')->skip(1)->firstOrFail();
        $this->enrollment($studentOne, $sessionA, $programA, 'SPRING-002');
        $this->enrollment($studentTwo, $sessionB, $programB, 'AUTUMN-002');

        $make = function (array $attributes) {
            return Announcement::create(array_merge([
                'type' => 'announcement',
                'message' => 'Announcement body text.',
                'target_type' => 'all',
                'published_at' => now()->subDay(),
                'is_active' => true,
            ], $attributes));
        };

        $all = $make(['title' => 'All Students Notice']);
        $sessionTargeted = $make(['title' => 'Session A Notice', 'target_type' => 'session', 'session_id' => $sessionA->id]);
        $programTargeted = $make(['title' => 'Program A Notice', 'target_type' => 'program', 'session_id' => $sessionA->id, 'program_id' => $programA->id]);
        $personal = $make(['title' => 'Personal Notice', 'target_type' => 'students', 'session_id' => $sessionA->id]);
        $personal->students()->attach($studentOne->id);
        $otherPersonal = $make(['title' => 'Other Student Notice', 'target_type' => 'students', 'session_id' => $sessionB->id]);
        $otherPersonal->students()->attach($studentTwo->id);
        $sessionBAnnouncement = $make(['title' => 'Session B Notice', 'target_type' => 'session', 'session_id' => $sessionB->id]);
        $inactive = $make(['title' => 'Inactive Notice', 'is_active' => false]);
        $expired = $make(['title' => 'Expired Notice', 'expires_at' => now()->subHour()]);
        $future = $make(['title' => 'Future Notice', 'published_at' => now()->addDay()]);

        $this->actingAs($userOne)->get(route('student.announcements.index'))->assertOk()
            ->assertSee('All Students Notice')
            ->assertSee('Session A Notice')
            ->assertSee('Program A Notice')
            ->assertSee('Personal Notice')
            ->assertSee('Unread')
            ->assertDontSee('Other Student Notice')
            ->assertDontSee('Session B Notice')
            ->assertDontSee('Inactive Notice')
            ->assertDontSee('Expired Notice')
            ->assertDontSee('Future Notice')
            ->assertSee('id="student-announcements-badge"', false);

        $dashboard = $this->actingAs($userOne)->get(route('student.dashboard'))->assertOk();
        $dashboard->assertSee('You have 4 new News / Announcement(s)')
            ->assertSee('announcementPopupModal')
            ->assertSee('Mark as Read')
            ->assertSee('unread-announcements-data', false)
            ->assertSee('All Students Notice');

        $this->actingAs($userOne)->get(route('student.announcements.show', $all))->assertOk()
            ->assertSee('All Students Notice')
            ->assertSee('Announcement body text.')
            ->assertSee('Mark as Read');
        $this->actingAs($userOne)->get(route('student.announcements.show', $otherPersonal))->assertForbidden();
        $this->actingAs($userOne)->get(route('student.announcements.show', $expired))->assertForbidden();
        $this->actingAs($userOne)->post(route('student.announcements.read', $otherPersonal))->assertForbidden();

        $this->actingAs($userOne)->postJson(route('student.announcements.read', $all))
            ->assertOk()
            ->assertJson(['read' => true, 'unread_count' => 3]);
        $this->assertDatabaseHas('announcement_reads', [
            'announcement_id' => $all->id,
            'student_id' => $studentOne->id,
        ]);
        $this->assertNotNull($all->reads()->where('student_id', $studentOne->id)->firstOrFail()->read_at);

        // Marking the same announcement read again is idempotent.
        $this->actingAs($userOne)->postJson(route('student.announcements.read', $all))
            ->assertOk()
            ->assertJson(['unread_count' => 3]);

        $this->actingAs($userOne)->get(route('student.announcements.index'))->assertOk()
            ->assertSee('Read')
            ->assertSee('Unread');

        foreach ([$sessionTargeted, $programTargeted, $personal] as $announcement) {
            $this->actingAs($userOne)->postJson(route('student.announcements.read', $announcement))->assertOk();
        }

        $this->actingAs($userOne)->get(route('student.dashboard'))->assertOk()
            ->assertDontSee('new News / Announcement(s)')
            ->assertDontSee('announcementPopupModal', false);

        // Student two sees only all-students notice, session B notice and their personal notice.
        $this->actingAs($userTwo)->get(route('student.announcements.index'))->assertOk()
            ->assertSee('All Students Notice')
            ->assertSee('Session B Notice')
            ->assertSee('Other Student Notice')
            ->assertDontSee('Session A Notice')
            ->assertDontSee('Program A Notice')
            ->assertDontSee('Personal Notice');

        $this->actingAs($userOne)->get(route('admin.announcements.index'))->assertForbidden();
    }

    public function test_admin_and_student_sidebar_menus_are_registered_and_authorized(): void
    {
        $this->seedBase();

        $adminMenu = Menu::where('slug', 'announcements')->firstOrFail();
        $this->assertSame('administration', $adminMenu->parent->slug);
        $this->assertSame('admin.announcements.index', $adminMenu->route_name);

        $studentMenu = Menu::where('slug', 'student-portal-announcements')->firstOrFail();
        $this->assertSame('student-portal-apps', $studentMenu->parent->slug);
        $this->assertSame('student.announcements.index', $studentMenu->route_name);

        $admin = $this->adminUser();
        $this->actingAs($admin)->get(route('admin.announcements.index'))->assertOk()
            ->assertSee('News &amp; Announcements', false);

        $student = Student::orderBy('id')->firstOrFail();
        $studentUser = $this->studentUser($student);
        $this->actingAs($studentUser)->get(route('student.announcements.index'))->assertOk()
            ->assertSee('News &amp; Announcements', false);
    }
}
