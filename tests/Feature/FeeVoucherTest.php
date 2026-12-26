<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\Institution;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class FeeVoucherTest extends TestCase
{
    use RefreshDatabase;

    public function test_print_and_pdf_use_matching_three_copy_data_and_optional_fine(): void
    {
        Storage::fake('media'); $this->seed(DemoSeeder::class);
        $institution = Institution::firstOrFail();
        $institution->update(['name' => 'Example College', 'address' => 'Main Road', 'phone' => '03001234567', 'is_active' => true]);
        $institution->addMedia(UploadedFile::fake()->image('logo.png', 64, 64));
        Bank::create(['bank_name' => 'Inactive Bank', 'branch_code' => '01', 'account_title' => 'Old', 'account_number' => 'NO-1', 'is_active' => false, 'is_collection_account' => true]);
        Bank::create(['bank_name' => 'Example Bank', 'branch_code' => '02', 'account_title' => 'College', 'account_number' => 'AC-0123', 'is_active' => true, 'is_collection_account' => true]);
        $student = Student::where('cnic', '35202-4587192-4')->firstOrFail();
        $enrollment = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'COL-0123', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        $challan = $enrollment->challans()->create(['challan_no' => 'CH-TEST', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-10', 'subtotal' => 10000, 'fine_amount' => 500, 'total_amount' => 10500, 'paid_amount' => 0, 'status' => 'unpaid']);
        $challan->items()->create(['description' => 'First Installment', 'amount' => 10000]);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Cashier', 'slug' => 'cashier', 'is_active' => true]);
        $role->menus()->attach(Menu::firstOrCreate(['slug' => 'challans'], ['name' => 'Challan Directory', 'route_name' => 'challans.index', 'route_pattern' => 'challans.*', 'is_active' => true]));
        $user->roles()->attach($role);
        $this->actingAs($user);
        $print = $this->get(route('challans.print', $challan));
        $print->assertOk()->assertSee("Bank's Copy")->assertSee("College's Copy")->assertSee("Student's Copy")->assertSee('CH-TEST')->assertSee('Example College')->assertSee('Example Bank')->assertDontSee('Inactive Bank')->assertSee('AC-0123')->assertSee('Ayesha Khan')->assertSee('COL-0123')->assertSee('First Installment')->assertSee('10,500.00')->assertSee('data:image/png;base64,', false)->assertSee('id="include-fine"', false);
        $print->assertDontSee('class="status-stamp ', false);
        $print->assertDontSee('Residential Status');
        $this->assertSame(3, substr_count($print->getContent(), '<td>CNIC No.</td><td>35202-4587192-4</td>'));
        $fine = $this->get(route('challans.print', ['challan' => $challan, 'include_fine' => 1]));
        $fine->assertOk()->assertSee('Late Payment Fine')->assertSee('PKR 1,000.00');
        $pdf = $this->get(route('challans.download-pdf', ['challan' => $challan, 'include_fine' => 1]));
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf->getContent()));
        $withoutFine = $this->get(route('challans.download-pdf', ['challan' => $challan, 'include_fine' => 0]));
        $withoutFine->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $withoutFine->getContent()));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80"><rect width="80" height="80" fill="#123456"/></svg>';
        $institution->addMedia(UploadedFile::fake()->createWithContent('logo.svg', $svg), 'logo');
        app(\Modules\Settings\Services\SettingsService::class)->forget();
        $this->get(route('challans.print', $challan))->assertOk()->assertSee('data:image/svg+xml;base64,', false);
        $svgPdf = $this->get(route('challans.download-pdf', $challan))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $svgPdf->getContent()));
        $student->update(['first_name' => 'Muhammad Abdullah Abdul Rahman', 'last_name' => 'Khan Siddiqui Qureshi']);
        $program = $enrollment->sessionProgram->program;
        $program->update(['title' => 'Bachelor of Science in Computer Science and Information Technology']);
        $this->get(route('challans.print', $challan))->assertOk()->assertSee('Muhammad Abdullah Abdul Rahman Khan Siddiqui Qureshi')->assertSee('Bachelor of Science in Computer Science and Information Technology');
        $longNames = $this->get(route('challans.download-pdf', ['challan' => $challan, 'include_fine' => 1]));
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $longNames->getContent()));
        $student->update(['first_name' => 'Ayesha', 'last_name' => 'Khan']);
        $program->update(['title' => 'Computer Science']);
        foreach (range(2, 8) as $number) $challan->items()->create(['description' => 'Fee item '.$number, 'amount' => 0]);
        $longPdf = $this->get(route('challans.download-pdf', ['challan' => $challan, 'include_fine' => 1]));
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $longPdf->getContent()));
        foreach (['paid' => 'PAID', 'cancelled' => 'CANCELLED'] as $status => $label) {
            $challan->update(['status' => $status]);
            $html = $this->get(route('challans.print', ['challan' => $challan, 'include_fine' => 1]))->assertOk()->getContent();
            $this->assertSame(3, substr_count($html, 'class="status-stamp '.$status.'"><span class="status-stamp-label">'.$label));
            foreach ([0, 1] as $includeFine) {
                $stampedPdf = $this->get(route('challans.download-pdf', ['challan' => $challan, 'include_fine' => $includeFine]));
                $stampedPdf->assertOk()->assertHeader('content-type', 'application/pdf');
                $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $stampedPdf->getContent()));
            }
        }
    }

    public function test_challan_routes_require_authentication(): void
    {
        $this->get('/challans/1/download-pdf')->assertRedirect(route('login'));
    }
}
