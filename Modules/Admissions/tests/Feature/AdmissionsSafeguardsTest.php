<?php

namespace Modules\Admissions\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\University;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AdmissionsSafeguardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::where('route_pattern', 'like', 'students.%')->orWhere('route_pattern', 'like', 'registrations.%')->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
    }

    public function test_student_and_program_are_locked_once_the_ledger_is_used(): void
    {
        [$first, $second] = SessionProgram::orderBy('id')->take(2)->get();
        $student = Student::firstOrFail();
        $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $first->id, 'college_roll_number' => 'R-01', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        $data = ['student_id' => $student->id, 'session_program_id' => $second->id, 'college_roll_number' => 'R-01', 'registration_date' => '2026-12-01', 'status' => 'active'];
        $url = route('registrations.update', $registration);

        $this->put($url, $data)->assertSessionHas('success');
        $this->assertSame($second->id, $registration->fresh()->session_program_id);

        app(StudentLedgerService::class)->postFeeCharge($registration, 500, '2026-12-01', 'Fee', auth()->id());
        $this->put($url, ['session_program_id' => $first->id] + $data)->assertSessionHas('error');
        $this->put($url, ['student_id' => Student::whereKeyNot($student->id)->firstOrFail()->id] + $data)->assertSessionHas('error');
        $this->put($url, ['status' => 'frozen'] + $data)->assertSessionHas('success');

        $registration->refresh();
        $this->assertSame([$student->id, $second->id, 'frozen'], [$registration->student_id, $registration->session_program_id, $registration->status]);
    }

    public function test_profile_shows_the_program_the_student_was_tested_for(): void
    {
        $level = CatalogProgram::firstOrFail()->program_level_id;
        $session = AcademicSession::create(['name' => 'Entry Session', 'code' => 'ENTRY', 'is_active' => true]);
        // Offerings are created in reverse, so an offering ID and a catalog ID can point to different programs.
        $programs = collect(['ALPHA', 'BRAVO'])->map(fn ($code) => CatalogProgram::create(['title' => "$code Studies", 'code' => $code, 'program_level_id' => $level, 'is_active' => true]));
        foreach ($programs->reverse() as $program) {
            $offering = SessionProgram::make(['academic_session_id' => $session->id, 'program_id' => $program->id, 'university_id' => University::firstOrFail()->id, 'allowed_seats' => 5, 'is_active' => true]);
            $offering->id = $programs->firstWhere('id', '!=', $program->id)->id;
            $offering->save();
        }
        $student = Student::firstOrFail();
        $student->admissionTests()->forceDelete();
        $this->post(route('students.test-marks.store', $student), ['academic_session_id' => $session->id, 'session_program_id' => $programs[0]->id, 'test_title' => 'Entry Test', 'obtained_marks' => 20, 'total_marks' => 100, 'status' => 'failed'])->assertSessionHasNoErrors();

        $this->get(route('students.show', $student))->assertOk()->assertSee('Entry Session')->assertSee('<td>ALPHA</td>', false)->assertDontSee('<td>BRAVO</td>', false)
            ->assertSee('Failed')->assertDontSee('Passed');
        $this->getJson(route('students.test-marks.session-programs', ['academic_session_id' => $session->id]))->assertOk()->assertJsonCount(2)->assertJsonFragment(['id' => $programs[0]->id, 'name' => 'ALPHA Studies']);

        $student->admissionTests()->first()->delete();
        $this->get(route('students.show', $student))->assertOk()->assertDontSee('<td>ALPHA</td>', false);
    }

    public function test_marksheets_and_result_cards_are_private(): void
    {
        Storage::fake('media');
        Storage::fake('media_private');
        $student = Student::firstOrFail();
        $academic = $student->academics()->create(['degree_level' => 'Matric', 'board_university' => 'Board', 'passing_year' => 2020, 'roll_no' => '1', 'total_marks' => 100, 'obtained_marks' => 80, 'percentage' => 80]);
        $test = $student->admissionTests()->create(['academic_session_id' => AcademicSession::firstOrFail()->id, 'test_title' => 'Entry', 'obtained_marks' => 60, 'total_marks' => 100, 'status' => 'passed']);
        $marksheet = $academic->addMedia(UploadedFile::fake()->image('marksheet.jpg'));
        $card = $test->addMedia(UploadedFile::fake()->image('card.png'));
        $photo = $student->addMedia(UploadedFile::fake()->image('photo.jpg'));

        $this->assertSame([$photo->file_name], Storage::disk('media')->allFiles());
        $this->get(route('students.show', $student))->assertOk()->assertSee($marksheet->url, false);
        $this->get(route('students.test-marks', $student))->assertOk();
        $this->get($marksheet->url)->assertOk()->assertHeader('content-type', 'image/jpeg');
        $this->get($card->url)->assertOk()->assertHeader('content-type', 'image/png');
        $this->get(route('students.academics.document', [$academic->id, $photo->id]))->assertNotFound();

        $this->actingAs(User::factory()->create());
        $this->get($marksheet->url)->assertForbidden();
        $this->get($card->url)->assertForbidden();
    }

    public function test_the_dashboard_groups_students_by_home_city(): void
    {
        DB::table('students')->update(['is_active' => '0']);
        $city = fn (string $title) => DB::table('mis_cities')->where('title', $title)->value('id') ?? DB::table('mis_cities')->insertGetId(['country' => 'PK', 'title' => $title]);
        $homes = [['Male', $city('BAHAWALPUR'), null], ['Female', $city('Multan'), null], ['Female', null, 'multan'], ['Female', null, null]];
        foreach ($homes as $i => [$gender, $home, $domicile]) {
            $id = DB::table('students')->insertGetId(['first_name' => 'S'.$i, 'last_name' => 'T', 'father_name' => 'F', 'cnic' => "88888-000000$i-1", 'dob' => '2005-01-01', 'gender' => $gender, 'domicile' => $domicile, 'is_active' => '1', 'status' => 'active']);
            $home && DB::table('addresses')->insert(['student_id' => $id, 'address_type' => 'permanent', 'address_line' => 'Street', 'mis_city_id' => $home]);
        }

        $read = fn (string $address) => app('dashboard.Admissions')->read('demographics', 0, ['address' => $address]);
        $data = $read('Islamia University Road, Bahawalpur');
        $this->assertSame(['Female' => 3, 'Male' => 1], collect($data['gender'])->sortKeys()->all());
        $this->assertSame(['Bahawalpur', 1, 2, 1, ['Multan' => 2]], [$data['localCity'], $data['local'], $data['others'], $data['unknown'], $data['origins']]);
        $this->assertNull($read('')['localCity']);
    }
}
