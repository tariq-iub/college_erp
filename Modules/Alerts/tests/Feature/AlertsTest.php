<?php

namespace Modules\Alerts\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\Alerts\Models\AlertBatch;
use Modules\Alerts\Models\AlertMessage;
use Modules\Alerts\Models\AlertSettings;
use Modules\Alerts\Models\AlertTemplate;
use Modules\Alerts\Services\PhoneNumber;
use Modules\Examinations\Contracts\ResultFigures;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Teaching\Contracts\AttendanceFigures;
use Tests\TestCase;

class AlertsTest extends TestCase
{
    use RefreshDatabase;

    private const SID = 'AC0123456789abcdef0123456789abcdef';

    private ProgramEnrollment $student;

    private ProgramEnrollment $other;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        ProgramEnrollment::query()->update(['status' => 'pending']);
        $role = Role::create(['name' => 'Office', 'slug' => 'office', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['alerts', 'alert-settings'])->pluck('id'));
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);
        $this->actingAs($user);
        [$this->student, $this->other] = Student::orderBy('id')->take(2)->get()->map(function (Student $student, int $index) {
            $student->forceFill(['first_name' => ['Sana', 'Omar'][$index], 'last_name' => '{{amount}}', 'contact_no' => ['0300-1234567', '042-35712345'][$index], 'emergency_contact_phone' => '0301-7654321'])->save();
            $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'ALT-'.$index, 'enrollment_date' => '2027-01-01', 'status' => 'active']);
            app(StudentLedgerService::class)->ensureStudentAccount($registration);
            app(StudentLedgerService::class)->postFeeCharge($registration, 5000, '2027-01-02', 'Fee', null);

            return $registration;
        })->all();
    }

    private function prepare(array $data = [], string $kind = 'fee_dues')
    {
        return $this->post(route('alerts.messages.store', $kind), $data + ['channel' => 'sms', 'contact' => 'guardian', 'students' => [$this->student->id, $this->other->id]]);
    }

    public function test_phone_numbers_are_checked(): void
    {
        foreach (['0300-1234567' => '+923001234567', '+92 300 1234567' => '+923001234567', '923001234567' => '+923001234567', '0092 300 1234567' => '+923001234567', '+44 7700 900123' => '+447700900123', '0044 7700 900123' => '+447700900123', '042-35712345' => null, '+924235712345' => null, '0300-123456' => null, '' => null] as $number => $expected) {
            $this->assertSame($expected, PhoneNumber::international((string) $number), (string) $number);
        }
    }

    public function test_fee_alerts_are_prepared_and_only_tested_until_a_provider_is_set(): void
    {
        $this->get(route('alerts.messages.create', ['fee_dues', 'channel' => 'sms', 'contact' => 'student']))->assertOk()->assertSee('+923001234567')->assertSee('1 without a usable mobile number')->assertSee('test mode');
        $this->get(route('alerts.messages.create', ['fee_dues', 'channel' => 'sms', 'contact' => 'student', 'minimum' => 6000]))->assertSee('No Students Need This Alert');
        $this->prepare(['contact' => 'student', 'students' => [$this->other->id]])->assertSessionHasErrors('alert');
        $this->prepare()->assertSessionHasNoErrors();
        $batch = AlertBatch::firstOrFail();
        // Braces in a student's own name stay as they are.
        $this->assertStringContainsString('Dear Sana {{amount}}, fees of ', $batch->messages()->orderByDesc('name')->first()->body);
        $this->assertSame(2, $batch->messages()->where('status', 'pending')->count());
        $this->post(route('alerts.messages.send', $batch))->assertSessionHas('success', 'Test mode: 2 messages checked. Nothing was sent.');
        $this->get(route('alerts.messages.show', $batch))->assertOk()->assertSee('Test Only');
        $this->delete(route('alerts.messages.destroy', $batch))->assertStatus(422);
        $this->get(route('alerts.messages.index', ['kind' => 'fee_dues']))->assertOk()->assertSee('Fee Dues — All Programs');
        $this->prepare();
        $this->travel(2)->days();
        $this->post(route('alerts.messages.send', AlertBatch::latest('id')->first()))->assertSessionHasErrors('alert');
        $this->assertSame(2, AlertMessage::where('status', 'pending')->count());
        $this->delete(route('alerts.messages.destroy', AlertBatch::latest('id')->first()))->assertRedirect(route('alerts.messages.index'));
        $this->assertSame(1, AlertBatch::count());
    }

    public function test_settings_keep_secrets_encrypted_and_hidden(): void
    {
        $data = ['sms_driver' => 'twilio', 'whatsapp_driver' => 'off', 'twilio_sid' => self::SID, 'twilio_token' => 'test-token-value', 'twilio_sms_from' => '+15005550006'];
        foreach (['http://sms.example.com/send', 'https://127.0.0.1/x', 'https://localhost/x', 'https://10.0.0.5/x'] as $url) $this->put(route('alerts.settings.update'), ['http_url' => $url] + $data)->assertSessionHasErrors('http_url');
        $this->put(route('alerts.settings.update'), $data)->assertSessionHasNoErrors();
        $this->put(route('alerts.settings.update'), ['twilio_token' => ''] + $data)->assertSessionHasNoErrors();
        $this->assertSame('test-token-value', AlertSettings::current()->twilio_token);
        $this->assertStringNotContainsString('test-token-value', DB::table('alert_settings')->value('twilio_token').DB::table('activity_log')->where('event', 'alerts.settings')->pluck('properties')->join(''));
        $this->get(route('alerts.settings.index'))->assertOk()->assertDontSee('test-token-value')->assertSee('Leave empty to keep it');

        $template = AlertTemplate::where('kind', 'fee_dues')->firstOrFail();
        $this->put(route('alerts.settings.template', $template), ['body' => 'Pay {{exam}}'])->assertSessionHasErrorsIn('template', 'body');
        $this->put(route('alerts.settings.template', $template), ['body' => 'Pay {{ amount }}, {{name}}'])->assertSessionHasNoErrors();
        $this->prepare(['channel' => 'whatsapp'])->assertSessionHasErrors('alert');
    }

    public function test_twilio_messages_are_sent_once_and_problems_are_reported(): void
    {
        AlertSettings::current()->update(['sms_driver' => 'twilio', 'whatsapp_driver' => 'twilio', 'twilio_sid' => self::SID, 'twilio_token' => 'test-token-value', 'twilio_sms_from' => '+15005550006', 'twilio_whatsapp_from' => '+14155238886']);
        Http::fake(['api.twilio.com/*' => Http::sequence()->push(['sid' => 'SM1', 'status' => 'queued'], 201)->push(['message' => 'Bad number test-token-value'], 400)->push('', 503)->push(['sid' => 'SM2'], 201)]);
        $this->prepare();
        $batch = AlertBatch::firstOrFail();
        $this->post(route('alerts.messages.send', $batch))->assertSessionHas(['success', 'error']);
        $this->assertSame(['failed' => 1, 'sent' => 1], $batch->messages()->toBase()->groupBy('status')->orderBy('status')->selectRaw('status, COUNT(*) AS total')->pluck('total', 'status')->all());
        $this->assertSame('Bad number ***', $batch->messages()->where('status', 'failed')->value('error'));
        $this->post(route('alerts.messages.send', $batch))->assertSessionHas('error', 'There is nothing left to send.');
        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => $request['To'] === '+923017654321' && $request['From'] === '+15005550006' && $request->hasHeader('Authorization', 'Basic '.base64_encode(self::SID.':test-token-value')));

        // Without a clear answer the message may have arrived, so it is never sent again.
        $this->post(route('alerts.messages.retry', $batch))->assertSessionHas('success');
        $this->post(route('alerts.messages.send', $batch));
        $this->assertSame(1, $batch->messages()->where('status', 'unknown')->count());
        $this->post(route('alerts.messages.retry', $batch))->assertSessionHas('success', '0 messages ready to send again.');
        $this->assertCount(2, $this->get(route('alerts.messages.create', ['fee_dues', 'channel' => 'sms', 'contact' => 'guardian']))->assertOk()->viewData('last'));

        $this->prepare(['channel' => 'whatsapp'])->assertSessionHasErrors('alert');
        AlertTemplate::where('kind', 'fee_dues')->update(['whatsapp_template' => 'HX0123456789abcdef0123456789abcdef', 'body' => '{{amount}} {{name}} {{amount}}']);
        $this->prepare(['channel' => 'whatsapp', 'students' => [$this->student->id]])->assertSessionHasNoErrors();
        $this->post(route('alerts.messages.send', AlertBatch::latest('id')->first()))->assertSessionHas('success');
        Http::assertSent(fn ($request) => ($request['To'] ?? '') === 'whatsapp:+923017654321' && $request['ContentSid'] === 'HX0123456789abcdef0123456789abcdef' && json_decode($request['ContentVariables'], true) === ['1' => format_currency(5000), '2' => 'Sana {{amount}}'] && ! isset($request['Body']));
    }

    public function test_another_sms_company_is_called_with_its_own_fields(): void
    {
        AlertSettings::current()->update(['sms_driver' => 'http', 'http_url' => 'https://sms.example.com/send', 'http_number_field' => 'to', 'http_message_field' => 'text', 'http_parameters' => "user=college\r\npass=a=b123", 'http_success_text' => 'OK']);
        Http::fake(['sms.example.com/*' => Http::sequence()->push('OK 1')->push('Error for a=b123')]);
        $this->prepare();
        $this->post(route('alerts.messages.send', AlertBatch::firstOrFail()));
        $this->assertSame(['sent' => 'OK 1', 'failed' => 'Error for ***'], AlertMessage::orderByDesc('status')->get()->mapWithKeys(fn ($message) => [$message->status => $message->reference ?? $message->error])->all());
        Http::assertSent(fn ($request) => $request->method() === 'POST' && $request['to'] === '923017654321' && $request['user'] === 'college' && $request['pass'] === 'a=b123' && str_starts_with($request['text'], 'Dear '));
    }

    public function test_attendance_and_result_alerts_find_the_right_students(): void
    {
        $semester = StudentSemester::create(['registration_id' => $this->student->id, 'semester_number' => 1, 'status' => 'current', 'started_on' => '2027-01-01']);
        $this->mock(CourseRoster::class, function ($mock) use ($semester) {
            $mock->shouldReceive('registeredCourses')->andReturn(collect([7, 8])->mapWithKeys(fn ($id) => [$id => (object) ['id' => $id, 'registration_id' => $this->student->id, 'course_id' => $id, 'credit_hours' => 3, 'student_semester_id' => $semester->id, 'semester_number' => 1, 'section_id' => null, 'started_on' => '2027-01-01', 'ended_on' => null]])->all());
            $mock->shouldReceive('courses')->andReturn([7 => (object) ['id' => 7, 'code' => 'CS-1', 'title' => 'A'], 8 => (object) ['id' => 8, 'code' => 'CS-2', 'title' => 'B']]);
        });
        $this->mock(AttendanceFigures::class, fn ($mock) => $mock->shouldReceive('forCourseRegistrations')->andReturn([7 => (object) ['held' => 10, 'attended' => 6, 'percent' => 60], 8 => (object) ['held' => 10, 'attended' => 9, 'percent' => 90]]));
        $this->mock(ResultFigures::class, function ($mock) {
            $mock->shouldReceive('published')->andReturn([(object) ['id' => 3, 'title' => 'Mid Term', 'session_program_id' => $this->student->session_program_id]]);
            $mock->shouldReceive('registrations')->with(3)->andReturn([$this->other->id]);
        });
        $filters = ['program_id' => $this->student->session_program_id, 'below' => 75];
        $this->get(route('alerts.messages.create', ['attendance', 'channel' => 'sms', 'contact' => 'student']))->assertSessionHasErrors('program_id');
        $this->get(route('alerts.messages.create', ['attendance', 'channel' => 'sms', 'contact' => 'student'] + $filters))->assertOk()->assertSee('CS-1 (60%)')->assertDontSee('CS-2 (');
        $this->prepare($filters, 'attendance')->assertSessionHasNoErrors();
        $this->assertStringContainsString('below 75% in CS-1 (60%)', AlertMessage::sole()->body);

        $this->get(route('alerts.messages.create', ['results', 'channel' => 'sms', 'contact' => 'guardian', 'exam_id' => 3]))->assertOk()->assertSee('Omar')->assertDontSee('Sana');
        $this->prepare(['exam_id' => 3], 'results')->assertSessionHasNoErrors();
        $this->assertStringContainsString('the result of Mid Term is published', AlertMessage::latest('id')->first()->body);
        $this->prepare(['exam_id' => 4], 'results')->assertSessionHasErrors('alert');
    }
}
