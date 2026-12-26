<?php

namespace Modules\Scholarships\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\SemesterBill;
use Modules\FinanceAccounting\Models\SemesterFee;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Scholarships\Models\ScholarshipAward;
use Modules\Scholarships\Models\ScholarshipPosting;
use Modules\Scholarships\Models\ScholarshipType;
use Tests\TestCase;

class ScholarshipsTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $program;

    private ProgramEnrollment $student;

    private ScholarshipType $half;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-10 09:00:00');
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['semester-billing', 'student-ledgers', 'scholarships', 'scholarship-posting'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $this->program = SessionProgram::orderBy('id')->firstOrFail();
        $this->program->program->update(['duration' => 3, 'duration_unit' => 'semester']);
        $this->student = ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => $this->program->id, 'college_roll_number' => 'SCH-1', 'enrollment_date' => '2026-01-01', 'status' => 'active']);
        StudentSemester::create(['registration_id' => $this->student->id, 'semester_number' => 1, 'status' => 'current', 'started_on' => '2026-09-01']);
        SemesterFee::create(['session_program_id' => $this->program->id, 'semester_number' => 1, 'fee_head_id' => FeeHead::create(['title' => 'Tuition X', 'is_active' => true])->id, 'amount' => 6001]);
        $this->post(route('scholarships.awards.types.store'), ['name' => 'Merit', 'kind' => 'percent', 'value' => 101])->assertSessionHasErrorsIn('type', 'value');
        $this->post(route('scholarships.awards.types.store'), ['name' => 'Merit', 'kind' => 'percent', 'value' => 50, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->half = ScholarshipType::firstOrFail();
    }

    private function billing(string $action)
    {
        $url = route('finance.semester-billing.show', [$this->program->id, 1]);

        return $this->from($url)->post(route('finance.semester-billing.store', [$this->program->id, 1]), [
            'action' => $action, 'fingerprint' => $this->get($url)->viewData('fingerprint'), 'entry_date' => '2026-12-10', 'due_date' => '2026-12-20', 'with_arrears' => 0,
            'students' => [$this->student->id => StudentSemester::where('registration_id', $this->student->id)->value('id')],
        ])->assertSessionHas('success');
    }

    private function award(ScholarshipType $type, array $data = [])
    {
        return $this->post(route('scholarships.awards.store'), $data + ['type_id' => $type->id, 'registration_id' => $this->student->id, 'from_semester' => 1]);
    }

    private function postDue()
    {
        $rows = $this->get(route('scholarships.posting.index'))->assertOk()->viewData('rows')->mapWithKeys(fn ($row) => ["{$row->award->id}-{$row->semester}" => $row->amount])->all();

        return $this->post(route('scholarships.posting.store'), ['rows' => $rows]);
    }

    private function balance(): int
    {
        return app(StudentLedgerService::class)->balances([$this->student->id])[$this->student->id] ?? 0;
    }

    public function test_a_scholarship_reduces_the_bill_and_its_challan_once(): void
    {
        $this->get(route('scholarships.awards.create', ['program_id' => $this->program->id]))->assertOk()->assertSee('SCH-1');
        $this->award($this->half, ['to_semester' => 9])->assertSessionHasErrors('to_semester');
        $this->award($this->half)->assertSessionHasNoErrors();
        $this->award($this->half)->assertSessionHasErrors('registration_id');
        $award = ScholarshipAward::firstOrFail();
        $this->get(route('scholarships.posting.index'))->assertSee('Nothing to Post');
        app(StudentLedgerService::class)->postFeeCharge($this->student, 700, '2026-12-01', 'Old Dues', null);
        $this->billing('charge');
        $this->post(route('scholarships.posting.store'), ['rows' => ["{$award->id}-1" => 6001]])->assertSessionHas('error');
        $this->assertSame(6701, $this->balance());
        $this->postDue()->assertSessionHas('success')->assertSessionMissing('error');
        $this->assertSame(3700, $this->balance());
        $this->post(route('scholarships.posting.store'), ['rows' => ["{$award->id}-1" => 3001]])->assertSessionHas('error');
        $this->assertSame(1, ScholarshipPosting::count());

        // The challan asks for the bill less the scholarship, and leaves the older dues out.
        $this->billing('challan');
        $challan = FeeChallan::with('items')->firstOrFail();
        $this->assertSame(3000, $challan->ledger_amount);
        $this->assertSame([6001, -3001], $challan->items->map(fn ($item) => (int) $item->amount)->all());
        $bill = SemesterBill::firstOrFail();
        $this->post(route('finance.semester-billing.reverse', $bill), ['reason' => 'x'])->assertSessionHasErrors('bill');

        $posting = ScholarshipPosting::firstOrFail();
        $this->post(route('scholarships.posting.reverse', $posting), ['reason' => 'Wrong'])->assertSessionHasNoErrors();
        $this->post(route('scholarships.posting.reverse', $posting), ['reason' => 'Wrong'])->assertSessionHasErrors('posting');
        $this->assertSame(6701, $this->balance());
        // The unpaid challan still fits in what is unpaid, so the scholarship can be posted again.
        $this->postDue()->assertSessionHas('success');
        $this->get(route('scholarships.awards.show', $award))->assertOk()->assertSee('Reversed')->assertSee('Posted');
        $this->get(route('finance.ledgers.show', $this->student))->assertOk()->assertSee('Scholarship: Merit (Semester 1)');
        $this->assertSame(0, (int) \DB::table('journal_lines')->selectRaw('SUM(debit) - SUM(credit) AS difference')->value('difference'));
    }

    public function test_scholarships_never_exceed_the_bill_or_take_money_on_a_challan(): void
    {
        $fixed = ScholarshipType::create(['name' => 'Sports', 'kind' => 'amount', 'value' => 5000, 'is_active' => true]);
        $this->award($this->half);
        $this->award($fixed, ['to_semester' => 1]);
        $this->billing('bill');
        $this->postDue()->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame(6001, $this->balance());
        app(StudentLedgerService::class)->cancelChallan($this->student, FeeChallan::firstOrFail());
        $this->postDue()->assertSessionHas('success');
        $this->assertSame([3001, 3000], ScholarshipPosting::orderBy('id')->pluck('amount')->all());
        $this->assertSame(0, $this->balance());

        $this->post(route('scholarships.awards.stop', ScholarshipAward::first()), ['reason' => 'Low marks'])->assertSessionHasNoErrors();
        $this->get(route('scholarships.awards.index', ['search' => 'sch-1', 'status' => 'stopped']))->assertOk()->assertSee('Merit')->assertSee('Stopped');
        $this->get(route('scholarships.awards.index', ['search' => 'nobody']))->assertSee('No Scholarships Found');
    }
}
