<?php

namespace Modules\Library\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\Certificates\Models\ClearanceDepartment;
use Modules\FacultyHR\Models\Employee;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Library\Models\Book;
use Modules\Library\Models\BookCopy;
use Modules\Library\Models\LibraryRule;
use Modules\Library\Models\Loan;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    private ProgramEnrollment $student;

    private User $librarian;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-01 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        $role = Role::create(['name' => 'Librarian', 'slug' => 'librarian', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['library', 'library-loans', 'library-books', 'library-rules', 'student-clearance'])->pluck('id'));
        $this->librarian = User::factory()->create(['is_active' => true]);
        $this->librarian->roles()->attach($role);
        $this->student = ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'LIB-1', 'enrollment_date' => '2026-01-01', 'status' => 'active']);
        $this->actingAs($this->librarian);
    }

    private function books(string $csv)
    {
        return $this->post(route('library.books.import'), ['file' => UploadedFile::fake()->createWithContent('books.csv', $csv)]);
    }

    private function stock(): void
    {
        $this->books("Accession No,Title,Author,ISBN,Price\nA-1,Physics,Khan,111,900\nA-2,Physics,Khan,111,900\nA-3,Chemistry,Ali,,\nA-4,Biology,Ali,,\n")->assertSessionHasNoErrors();
    }

    private function issue(string $number, string $type = 'student', ?int $id = null)
    {
        return $this->post(route('library.loans.store', [$type, $id ?? $this->student->id]), ['accession_no' => $number]);
    }

    private function finish(Loan $loan, array $data = [])
    {
        return $this->post(route('library.loans.close', $loan), $data + ['outcome' => 'returned']);
    }

    private function balance(): int
    {
        return app(StudentLedgerService::class)->balances([$this->student->id])[$this->student->id] ?? 0;
    }

    public function test_the_catalog_is_imported_and_managed(): void
    {
        $this->books("Title\nX\n")->assertSessionHasErrors('file');
        $this->books("Accession No,Title,Price\nA-1,X,5\nA-1,Y,5\nA-2,,5\nA-3,Z,abc\n")->assertSessionHasErrors('file');
        $this->assertDatabaseCount('library_copies', 0);
        $this->stock();
        $this->assertSame([3, 4], [Book::count(), BookCopy::count()]);
        $this->books("Accession No,Title\nA-1,X\n")->assertSessionHasErrors('file');
        $this->get(route('library.books.index', ['search' => 'A-2']))->assertOk()->assertSee('Physics')->assertSee('2 of 2')->assertDontSee('Chemistry');
        $this->get(route('library.books.create'))->assertOk();
        $this->post(route('library.books.store'), ['title' => 'New'])->assertRedirect(route('library.books.edit', Book::max('id')));
        $book = Book::where('title', 'New')->firstOrFail();
        $this->post(route('library.books.copies.store', $book), ['accession_no' => 'A-1'])->assertSessionHasErrorsIn('copy', 'accession_no');
        $this->post(route('library.books.copies.store', $book), ['accession_no' => 'N-1'])->assertSessionHasNoErrors();
        $copy = $book->copies()->firstOrFail();
        $this->patch(route('library.books.copies.toggle', $copy))->assertSessionHas('success');
        $this->get(route('library.books.edit', $book))->assertOk()->assertSee('Put Back');
        $this->issue('N-1')->assertSessionHasErrors('accession_no');
        $this->assertStringContainsString('Accession No', $this->get(route('library.books.template'))->streamedContent());
    }

    public function test_books_are_issued_renewed_and_returned_with_a_fine_on_the_ledger(): void
    {
        $this->stock();
        $this->get(route('library.loans.index', ['person' => 'lib-1']))->assertOk()->assertSee(route('library.loans.borrower', ['student', $this->student->id]));
        $this->issue('A-1')->assertSessionHasNoErrors();
        $this->issue('A-1')->assertSessionHasErrors('accession_no');
        $this->issue('A-2')->assertSessionHasNoErrors();
        $this->issue('A-3')->assertSessionHasErrors('accession_no');
        [$first, $second] = Loan::orderBy('id')->get()->all();
        $this->assertSame('2027-01-15', $first->due_on->toDateString());
        $this->patch(route('library.books.copies.toggle', $first->copy_id))->assertSessionHas('error');
        LibraryRule::where('borrower_type', 'student')->update(['fine_per_day' => 99]);

        $this->travelTo('2027-01-15 09:00:00');
        $this->post(route('library.loans.renew', $first))->assertSessionHasNoErrors();
        $this->post(route('library.loans.renew', $first))->assertSessionHasErrors('loan');
        $this->finish($second)->assertSessionHasNoErrors();
        $this->assertSame(0, $this->balance());

        $this->travelTo('2027-02-01 09:00:00');
        $this->get(route('library.loans.index', ['show' => 'overdue']))->assertOk()->assertSee('Physics')->assertSee('Overdue');
        $this->issue('A-3')->assertSessionHasErrors('accession_no');
        $this->post(route('library.loans.renew', $first))->assertSessionHasErrors('loan');
        $this->get(route('library.loans.show', $first))->assertOk()->assertSee('3 days late');
        $this->finish($first, ['charge' => 31])->assertSessionHasErrors('fine');
        $this->finish($first, ['charge' => 20])->assertSessionHasErrors('note');
        $this->assertSame('issued', $first->copy->refresh()->status);
        $this->finish($first, ['charge' => 30])->assertSessionHasNoErrors();
        $this->finish($first, ['charge' => 30])->assertSessionHasErrors('loan');
        $this->assertSame([30, 'available'], [$this->balance(), $first->copy->refresh()->status]);
        $this->get(route('library.loans.borrower', ['student', $this->student->id]))->assertOk()->assertSee('Returned');
        $this->post(route('library.loans.reverse', $first), ['reason' => 'Holiday'])->assertSessionHasNoErrors();
        $this->post(route('library.loans.reverse', $first), ['reason' => 'Holiday'])->assertSessionHasErrors('loan');
        $this->assertSame(0, $this->balance());
    }

    public function test_lost_books_and_employees(): void
    {
        $this->stock();
        $employee = Employee::create(['employee_code' => 'E-9', 'name' => 'Bilal Test', 'email' => 'e9@example.test', 'status' => 'active', 'employment_type' => 'permanent']);
        $this->issue('A-1');
        $this->issue('A-3', 'employee', $employee->id)->assertSessionHasNoErrors();
        [$own, $staff] = Loan::orderBy('id')->get()->all();
        $this->travelTo('2027-06-01 09:00:00');
        $this->assertSame(0, $staff->fineToday());
        $this->finish($staff, ['outcome' => 'lost', 'charge' => 5])->assertSessionHasErrors('charge');
        $this->finish($staff)->assertSessionHasNoErrors();
        $this->finish($own, ['outcome' => 'lost', 'charge' => 900])->assertSessionHasNoErrors();
        $this->assertSame([900, 'lost'], [$this->balance(), $own->copy->refresh()->status]);
        $this->student->update(['status' => 'dropped']);
        $this->issue('A-4')->assertSessionHasErrors('accession_no');
        $this->get(route('library.loans.borrower', ['student', $this->student->id]))->assertOk()->assertSee('cannot borrow books now');
        $this->get(route('library.loans.borrower', ['student', 999999]))->assertNotFound();
        $this->get(route('library.loans.index', ['show' => 'all']))->assertOk()->assertSee('Bilal Test')->assertSee('Lost');
        $this->get(route('library.rules.index'))->assertOk();
        $this->put(route('library.rules.update', LibraryRule::where('borrower_type', 'employee')->first()), ['loan_days' => 60, 'max_books' => 9, 'max_renewals' => 0, 'fine_per_day' => 50])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('library_rules', ['borrower_type' => 'employee', 'loan_days' => 60, 'fine_per_day' => 0]);
    }

    public function test_library_clearance_is_automatic_once_the_catalog_is_in_use(): void
    {
        $library = ClearanceDepartment::where('name', 'Library')->firstOrFail();
        $page = route('certificates.students.show', $this->student);
        $clear = route('certificates.students.clear', [$this->student, $library]);
        $this->put($clear)->assertSessionHas('success');
        $this->get(route('certificates.students.index', ['search' => 'LIB-1']))->assertOk()->assertSee('1 of 3');
        $this->stock();
        $this->issue('A-1');
        $this->get($page)->assertOk()->assertSee('1 book not returned');
        $this->get(route('certificates.students.index', ['search' => 'LIB-1']))->assertSee('0 of 3');
        $this->put($clear)->assertSessionHas('error');
        $this->finish(Loan::firstOrFail());
        $this->get($page)->assertSee('No books to return');
        $this->get(route('certificates.students.index', ['search' => 'LIB-1']))->assertSee('1 of 3');
    }

    public function test_a_student_sees_only_their_own_books(): void
    {
        $this->stock();
        $this->issue('A-1');
        $other = ProgramEnrollment::create(['student_id' => Student::orderByDesc('id')->firstOrFail()->id, 'session_program_id' => $this->student->session_program_id, 'college_roll_number' => 'LIB-2', 'enrollment_date' => '2026-01-01', 'status' => 'active']);
        $this->issue('A-4', 'student', $other->id)->assertSessionHasNoErrors();
        $pupil = User::factory()->create(['is_active' => true]);
        $pupil->roles()->attach(Role::where('slug', 'student')->firstOrFail());
        Student::whereKey($this->student->student_id)->update(['user_id' => $pupil->id]);
        $response = $this->actingAs($pupil)->get(route('student.library.index', ['search' => 'chem']))->assertOk()->assertSee('A-1')->assertSee('Chemistry')->assertDontSee('A-4');
        $this->assertCount(1, $response->viewData('loans'));
        $this->get(route('library.loans.index'))->assertForbidden();
    }
}
