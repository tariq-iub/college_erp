<?php

namespace Modules\Academics\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\University;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SessionProgramSafeguardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['session-programs', 'academic-sessions'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
    }

    private function offering(array $changes = []): array
    {
        $existing = SessionProgram::firstOrFail();

        return $changes + ['academic_session_id' => $existing->academic_session_id, 'program_id' => $existing->program_id, 'university_id' => $existing->university_id, 'allowed_seats' => 10, 'is_active' => 1];
    }

    public function test_one_program_can_be_offered_by_two_universities_in_a_session(): void
    {
        $other = University::create(['name' => 'Second University']);
        $this->post(route('session-programs.store'), $this->offering(['university_id' => $other->id]))->assertSessionHasNoErrors()->assertRedirect(route('session-programs.index'));
        $this->post(route('session-programs.store'), $this->offering(['university_id' => $other->id]))->assertSessionHasErrors('program_id');

        $offering = $this->offering();
        $this->assertSame(2, SessionProgram::where('academic_session_id', $offering['academic_session_id'])->where('program_id', $offering['program_id'])->count());
        $this->assertCount(1, app(ProgramCatalog::class)->programsForSession($offering['academic_session_id'])->where('id', $offering['program_id']));
    }

    public function test_pdf_letters_are_accepted_and_only_served_to_authorized_users(): void
    {
        Storage::fake('media');
        Storage::fake('media_private');
        $program = SessionProgram::firstOrFail();
        $pdf = UploadedFile::fake()->createWithContent('letter.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $this->put(route('session-programs.update', $program), $this->offering(['letter' => $pdf]))->assertSessionHasNoErrors();

        $letter = $program->media()->firstOrFail();
        Storage::disk('media_private')->assertExists($letter->file_name);
        $this->assertSame([], Storage::disk('media')->allFiles());
        foreach (['index' => [], 'show' => $program, 'edit' => $program] as $page => $parameters) {
            $this->get(route("session-programs.$page", $parameters))->assertOk()->assertSee('<iframe', false)->assertSee($letter->url, false);
        }

        $response = $this->get($letter->url)->assertOk()->assertHeader('content-type', 'application/pdf')->assertHeader('x-content-type-options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('cache-control'));
        $this->assertStringStartsWith('inline', $response->headers->get('content-disposition'));

        $another = SessionProgram::whereKeyNot($program->id)->firstOrFail();
        $this->get(route('session-programs.letter', [$another->id, $letter->id]))->assertNotFound();
        $this->actingAs(User::factory()->create())->get($letter->url)->assertForbidden();
        auth()->logout();
        $this->get($letter->url)->assertRedirect(route('login'));
    }

    public function test_session_with_registrations_cannot_be_permanently_deleted(): void
    {
        $program = SessionProgram::firstOrFail();
        $session = $program->academicSession;
        $registration = ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => $program->id, 'college_roll_number' => 'A-01', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        $registration->ledgerAccount()->delete();
        $registration->delete();
        $session->delete();

        $this->delete(route('sessions.force-delete', $session->id))->assertRedirect()->assertSessionHas('error');
        $this->assertSoftDeleted($session);
        $this->assertModelExists($registration);
    }

    public function test_session_used_by_another_module_cannot_be_permanently_deleted(): void
    {
        Storage::fake('media_private');
        $session = AcademicSession::create(['name' => 'Referenced', 'code' => 'REF']);
        $program = SessionProgram::create($this->offering(['academic_session_id' => $session->id]));
        $letter = $program->addMedia(UploadedFile::fake()->image('letter.jpg'));
        DB::statement('CREATE TABLE session_references (id INTEGER PRIMARY KEY, session_id INTEGER NOT NULL REFERENCES academic_sessions(id) ON DELETE RESTRICT)');
        DB::table('session_references')->insert(['session_id' => $session->id]);
        $session->delete();

        $this->delete(route('sessions.force-delete', $session->id))->assertRedirect()->assertSessionHas('error');
        $this->assertSoftDeleted($session);
        $this->assertModelExists($letter);
        Storage::disk('media_private')->assertExists($letter->file_name);

        DB::table('session_references')->delete();
        $this->delete(route('sessions.force-delete', $session->id))->assertSessionHas('success');
        $this->assertModelMissing($session);
        Storage::disk('media_private')->assertMissing($letter->file_name);
    }
}
