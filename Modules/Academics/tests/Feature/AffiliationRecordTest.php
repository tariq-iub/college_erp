<?php

namespace Modules\Academics\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\AffiliationRecord;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AffiliationRecordTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $program;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-26 10:00:00');
        Storage::fake('media_private');
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['session-programs', 'academic-sessions'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $this->program = SessionProgram::firstOrFail();
    }

    private function details(array $changes = []): array
    {
        return $changes + ['type' => 'initial', 'status' => 'approved', 'reference_number' => 'AFF-1', 'valid_from' => '2026-01-01', 'valid_until' => '2027-12-31'];
    }

    public function test_renewals_and_their_letters_form_a_history(): void
    {
        $this->get(route('session-programs.affiliations.create', $this->program))->assertOk();
        $this->post(route('session-programs.affiliations.store', $this->program), $this->details(['fee_paid' => 25000, 'letter' => UploadedFile::fake()->image('first.jpg')]))
            ->assertSessionHasNoErrors()->assertRedirect(route('session-programs.show', $this->program))->assertSessionHas('success');
        $record = AffiliationRecord::firstOrFail();
        $first = $record->media()->firstOrFail();
        $this->put(route('session-programs.affiliations.update', [$this->program, $record->id]), $this->details(['letter' => UploadedFile::fake()->image('second.jpg')]))->assertSessionHasNoErrors();
        $this->post(route('session-programs.affiliations.store', $this->program), $this->details(['type' => 'renewal', 'status' => 'applied', 'valid_from' => null, 'valid_until' => null, 'reference_number' => 'AFF-2']))->assertSessionHasNoErrors();

        $this->assertSame(2, $record->media()->count());
        Storage::disk('media_private')->assertExists($first->file_name);
        $this->get(route('session-programs.show', $this->program))->assertOk()->assertSeeInOrder(['AFF-2', 'AFF-1', 'View Letter', 'Earlier Letter']);
        $this->get(route('session-programs.affiliations.edit', [$this->program, $record->id]))->assertOk()->assertSee('2027-12-31');
        // An open application does not replace the approval in force.
        $this->assertTrue($this->program->currentAffiliation()->first()->is($record));

        $this->get($first->url)->assertOk()->assertHeader('content-type', 'image/jpeg');
        $other = SessionProgram::whereKeyNot($this->program->id)->firstOrFail();
        $this->get(route('session-programs.affiliations.edit', [$other, $record->id]))->assertNotFound();
        $this->actingAs(User::factory()->create())->get($first->url)->assertForbidden();
    }

    public function test_records_are_validated_deleted_and_restored(): void
    {
        $store = route('session-programs.affiliations.store', $this->program);
        $this->post($store, $this->details(['valid_from' => null]))->assertSessionHasErrors('valid_from');
        $this->post($store, $this->details(['valid_until' => '2025-01-01']))->assertSessionHasErrors('valid_until');
        $this->post($store, $this->details(['letter' => UploadedFile::fake()->create('letter.txt', 5, 'text/plain')]))->assertSessionHasErrors('letter');
        $this->assertSame(0, AffiliationRecord::count());

        $this->post($store, $this->details());
        $record = AffiliationRecord::firstOrFail();
        $this->delete(route('session-programs.affiliations.destroy', [$this->program, $record->id]))->assertSessionHas('success');
        $this->assertSoftDeleted($record);
        $this->get(route('session-programs.show', $this->program))->assertDontSee('AFF-1');
        $this->get(route('session-programs.show', [$this->program, 'show_deleted' => 1]))->assertSee('AFF-1')->assertSee('Restore Affiliation Record');
        $this->post(route('session-programs.affiliations.restore', [$this->program, $record->id]))->assertSessionHas('success');
        $this->assertNotSoftDeleted($record);
    }

    public function test_directory_filters_agree_with_the_state_of_each_record(): void
    {
        $cases = [
            'expired' => ['valid_until' => '2026-12-25'],
            'renewal_due' => ['valid_until' => '2027-01-31'],
            'approved' => ['valid_until' => '2027-12-31'],
        ];
        $record = $this->program->affiliationRecords()->create($this->details());
        foreach ($cases + ['due by date' => ['valid_until' => '2027-12-31', 'renewal_due_on' => '2026-12-26'], 'last day' => ['valid_until' => '2026-12-26']] as $name => $changes) {
            $record->update($changes + ['renewal_due_on' => null]);
            $state = isset($cases[$name]) ? $name : 'renewal_due';
            $this->assertSame($state, $record->fresh()->state(), $name);
            foreach (['expired', 'renewal_due'] as $filter) {
                $ids = $this->get(route('session-programs.index', ['affiliation' => $filter]))->assertOk()->viewData('sessionPrograms')->modelKeys();
                $this->assertSame($filter === $state ? [$this->program->id] : [], $ids, "$name / $filter");
            }
        }
        $this->assertNotContains($this->program->id, $this->get(route('session-programs.index', ['affiliation' => 'none']))->viewData('sessionPrograms')->modelKeys());
    }

    public function test_replacing_the_program_letter_keeps_the_earlier_one(): void
    {
        $data = $this->program->only(['academic_session_id', 'program_id', 'university_id', 'allowed_seats']) + ['is_active' => 1];
        foreach (['one.jpg', 'two.jpg'] as $name) {
            $this->put(route('session-programs.update', $this->program), $data + ['letter' => UploadedFile::fake()->image($name)])->assertSessionHasNoErrors();
        }
        [$old, $new] = $this->program->media()->orderBy('id')->get();
        $this->assertTrue($this->program->getFirstMedia()->is($new));
        Storage::disk('media_private')->assertExists([$old->file_name, $new->file_name]);
        $this->get(route('session-programs.show', $this->program))->assertOk()->assertSee('Previous Letters')->assertSee($old->url, false);
        $this->get($old->url)->assertOk();
    }

    public function test_allowed_seats_cannot_drop_below_the_seats_filled(): void
    {
        foreach (Student::take(2)->get() as $index => $student) {
            ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $this->program->id, 'college_roll_number' => "S-$index", 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        }
        $data = $this->program->only(['academic_session_id', 'program_id', 'university_id']) + ['is_active' => 1];
        $url = route('session-programs.update', $this->program);
        $this->put($url, $data + ['allowed_seats' => 1])->assertSessionHasErrors('allowed_seats');
        $this->put($url, $data + ['allowed_seats' => 2])->assertSessionHasNoErrors();

        // A program that is already over its limit can still be edited.
        SessionProgram::whereKey($this->program->id)->update(['allowed_seats' => 1]);
        $this->put($url, $data + ['allowed_seats' => 1, 'remarks' => 'Edited'])->assertSessionHasNoErrors();
        $this->assertSame('Edited', $this->program->fresh()->remarks);
        $this->get(route('session-programs.index'))->assertOk()->assertSee('2 / 1');
    }

    public function test_intake_type_is_optional_and_validated(): void
    {
        $data = ['name' => 'Session X', 'code' => 'SX', 'is_active' => 1];
        $this->post(route('sessions.store'), $data + ['intake_type' => 'winter'])->assertSessionHasErrors('intake_type');
        $this->post(route('sessions.store'), $data)->assertSessionHasNoErrors();
        $session = AcademicSession::where('code', 'SX')->firstOrFail();
        $this->assertNull($session->intake_type);
        $this->put(route('sessions.update', $session), $data + ['intake_type' => 'spring'])->assertSessionHasNoErrors();
        $this->assertSame('spring', $session->fresh()->intake_type);
        foreach (['index' => [], 'show' => $session, 'edit' => $session, 'create' => []] as $page => $parameters) {
            $this->get(route("sessions.$page", $parameters))->assertOk()->assertSee('Spring');
        }
    }

    public function test_permanent_session_deletion_removes_affiliation_letters(): void
    {
        $session = AcademicSession::create(['name' => 'Old', 'code' => 'OLD']);
        $program = SessionProgram::create(['academic_session_id' => $session->id] + $this->program->only(['program_id', 'university_id', 'allowed_seats']));
        $record = $program->affiliationRecords()->create($this->details());
        $letter = $record->addMedia(UploadedFile::fake()->image('letter.jpg'));
        $record->delete();
        $session->delete();
        $this->delete(route('sessions.force-delete', $session->id))->assertSessionHas('success');
        $this->assertModelMissing($record);
        $this->assertModelMissing($letter);
        Storage::disk('media_private')->assertMissing($letter->file_name);
    }
}
