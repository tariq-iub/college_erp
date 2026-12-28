<?php

namespace Modules\Library\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\FinanceAccounting\Contracts\StudentCharges;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Library\Models\BookCopy;
use Modules\Library\Models\LibraryRule;
use Modules\Library\Models\Loan;

class LoanService
{
    public function __construct(
        private RegistrationRoster $registrations, private StudentDirectory $students, private ProgramCatalog $programs, private EmployeeDirectory $employees,
        private StudentCharges $charges, private AuditService $audit,
    ) {}

    public function issue(string $accessionNo, string $type, int $borrowerId, int $userId): Loan
    {
        return DB::transaction(function () use ($accessionNo, $type, $borrowerId, $userId) {
            // Locking the rule makes issues to one kind of borrower wait for each other, so the limit holds.
            $rule = LibraryRule::where('borrower_type', $type)->lockForUpdate()->firstOrFail();
            $copy = BookCopy::where('accession_no', trim($accessionNo))->lockForUpdate()->first() ?? $this->fail('accession_no', 'No book has this accession number.');
            if ($copy->status !== 'available') $this->fail('accession_no', 'This book is '.mb_strtolower(BookCopy::STATUSES[$copy->status]).'.');
            if (! $this->borrower($type, $borrowerId)?->can_borrow) $this->fail('accession_no', 'This person cannot borrow books, because the registration or job is not active.');
            $loans = Loan::open()->where(['borrower_type' => $type, 'borrower_id' => $borrowerId])->get();
            if ($loans->count() >= $rule->max_books) $this->fail('accession_no', "The limit of {$rule->max_books} ".Str::plural('book', $rule->max_books).' is reached.');
            if ($loans->contains(fn (Loan $loan) => $loan->daysLate() > 0)) $this->fail('accession_no', 'This person has an overdue book. It must be returned first.');
            $copy->update(['status' => 'issued']);

            return Loan::create(['copy_id' => $copy->id, 'borrower_type' => $type, 'borrower_id' => $borrowerId, 'issued_on' => today(), 'due_on' => today()->addDays($rule->loan_days), 'fine_per_day' => $type === 'student' ? $rule->fine_per_day : 0, 'issued_by' => $userId]);
        });
    }

    public function renew(int $loanId): Loan
    {
        return DB::transaction(function () use ($loanId) {
            $loan = $this->lock($loanId);
            $rule = LibraryRule::where('borrower_type', $loan->borrower_type)->firstOrFail();
            if ($loan->daysLate() > 0) $this->fail('loan', 'An overdue book cannot be renewed.');
            if ($loan->renewals >= $rule->max_renewals) $this->fail('loan', 'This book cannot be renewed again.');
            $loan->update(['due_on' => today()->addDays($rule->loan_days), 'renewals' => $loan->renewals + 1]);

            return $loan;
        });
    }

    /** Take a book back. A late fine lower than the full amount needs a note. */
    public function giveBack(int $loanId, int $fine, ?string $note, int $userId): Loan
    {
        return DB::transaction(function () use ($loanId, $fine, $note, $userId) {
            $loan = $this->lock($loanId);
            $full = $loan->fineToday();
            if ($fine > $full) $this->fail('fine', 'The late fine is '.format_currency($full).' at most.');
            if ($fine < $full && blank($note)) $this->fail('note', 'Give a reason for reducing the fine.');

            return $this->close($loan, 'returned', $fine, $note, $userId, 'Library fine: '.$loan->copy->accession_no);
        });
    }

    public function lose(int $loanId, int $charge, ?string $note, int $userId): Loan
    {
        return DB::transaction(function () use ($loanId, $charge, $note, $userId) {
            $loan = $this->lock($loanId);
            if ($charge > 0 && $loan->borrower_type !== 'student') $this->fail('charge', 'Only students can be charged here. Recover the price from an employee through payroll.');

            return $this->close($loan, 'lost', $charge, $note, $userId, 'Lost library book: '.$loan->copy->accession_no);
        });
    }

    public function reverseCharge(int $loanId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($loanId, $reason, $userId) {
            $loan = Loan::with('copy')->whereKey($loanId)->lockForUpdate()->firstOrFail();
            if (! $loan->ledger_posting_id || $loan->charge_reversed_at) $this->fail('loan', 'There is no charge to reverse.');
            $this->charges->reverse($loan->ledger_posting_id, 'Reversal of library charge: '.$loan->copy->accession_no, $userId);
            $loan->update(['charge_reversed_at' => now(), 'note' => mb_substr(trim($loan->note.' Charge reversed: '.$reason), 0, 255)]);
            $this->audit->log('library.charge_reversed', 'Library charge reversed.', $loan, ['amount' => $loan->charge, 'reason' => $reason]);
        });
    }

    /** One borrower, or null when there is none. */
    public function borrower(string $type, int $id): ?object
    {
        return $this->borrowers([(object) ['borrower_type' => $type, 'borrower_id' => $id]])["{$type}-{$id}"] ?? null;
    }

    /**
     * Names for a list of loans, keyed like "student-12".
     *
     * @return Collection<string, object{type: string, id: int, name: string, detail: string, can_borrow: bool}>
     */
    public function borrowers(iterable $loans): Collection
    {
        $ids = collect($loans)->groupBy('borrower_type')->map(fn ($loans) => $loans->pluck('borrower_id')->unique());
        $result = collect();
        if (isset($ids['student'])) $result = $result->merge($this->describeStudents($this->allRegistrations()->only($ids['student']->all())));
        if (isset($ids['employee'])) $result = $result->merge($this->allEmployees()->only($ids['employee']->map(fn ($id) => "employee-{$id}")->all()));

        return $result;
    }

    /** Up to 50 people whose name, roll number, or employee code matches. */
    public function find(string $search): Collection
    {
        $search = mb_strtolower(trim($search));
        if ($search === '') return collect();
        $students = array_flip($this->students->matching($search));
        $registrations = $this->allRegistrations()->where('status', '!=', 'pending')->filter(fn ($registration) => isset($students[$registration->student_id]) || Str::contains(mb_strtolower($registration->college_roll_number.' '.$registration->roll_no), $search));

        return $this->describeStudents($registrations->take(50))->merge($this->allEmployees()->filter(fn ($employee) => Str::contains(mb_strtolower($employee->name.' '.$employee->detail), $search)))->take(50);
    }

    private function allRegistrations(): Collection
    {
        return $this->registrations->forPrograms($this->programs->offerings()->keys()->all());
    }

    private function describeStudents(Collection $registrations): Collection
    {
        $names = $this->students->names($registrations->pluck('student_id')->unique()->values()->all());
        $programs = $this->programs->offerings();

        return $registrations->mapWithKeys(fn ($registration) => ["student-{$registration->id}" => (object) [
            'type' => 'student', 'id' => $registration->id, 'name' => $names[$registration->student_id]->name ?? '—', 'can_borrow' => $registration->status === 'active',
            'detail' => collect([$registration->college_roll_number, $programs->get($registration->session_program_id)?->program, $programs->get($registration->session_program_id)?->session])->filter()->join(' · '),
        ]]);
    }

    private function allEmployees(): Collection
    {
        return collect($this->employees->employedBy(today()->toDateString()))->mapWithKeys(fn ($employee) => ["employee-{$employee->id}" => (object) [
            'type' => 'employee', 'id' => $employee->id, 'name' => $employee->name, 'can_borrow' => true, 'detail' => collect([$employee->code, $employee->designation, $employee->department])->filter()->join(' · '),
        ]]);
    }

    private function close(Loan $loan, string $outcome, int $charge, ?string $note, int $userId, string $narration): Loan
    {
        $loan->copy->update(['status' => $outcome === 'lost' ? 'lost' : 'available']);
        $posting = $charge > 0 ? $this->charges->fine($loan->borrower_id, $charge, today()->toDateString(), $narration, $userId) : null;
        $loan->update(['closed_on' => today(), 'outcome' => $outcome, 'charge' => $charge, 'note' => $note, 'ledger_posting_id' => $posting, 'closed_by' => $userId]);

        return $loan;
    }

    private function lock(int $loanId): Loan
    {
        $copy = BookCopy::whereKey(Loan::whereKey($loanId)->value('copy_id'))->lockForUpdate()->firstOrFail();
        $loan = Loan::whereKey($loanId)->lockForUpdate()->firstOrFail();
        if ($loan->closed_on) $this->fail('loan', 'This book is already returned.');

        return $loan->setRelation('copy', $copy);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
