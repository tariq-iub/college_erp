<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FinanceAccounting\Contracts\StudentCharges;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LedgerPosting;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\SemesterBill;

/** Each posting is also a ledger posting. For a scholarship, its source is the semester bill. */
class StudentChargesService implements StudentCharges
{
    public function __construct(private StudentLedgerService $ledger) {}

    public function bills(array $registrationIds): array
    {
        $bills = SemesterBill::active()->whereIn('registration_id', $registrationIds)->orderBy('semester_number')->get();
        $discounted = LedgerPosting::activeScholarships($bills->modelKeys())->groupBy('source_id')->selectRaw('source_id, SUM(amount) AS total')->pluck('total', 'source_id');
        $result = [];
        foreach ($bills as $bill) $result[$bill->registration_id][$bill->semester_number] = (object) ['amount' => $bill->amount, 'discounted' => (int) ($discounted[$bill->id] ?? 0)];

        return $result;
    }

    public function discount(int $registrationId, int $semester, int $amount, string $date, string $narration, ?int $userId): int
    {
        return DB::transaction(function () use ($registrationId, $semester, $amount, $date, $narration, $userId) {
            $registration = ProgramEnrollment::whereKey($registrationId)->lockForUpdate()->firstOrFail();
            $bill = SemesterBill::active()->where(['registration_id' => $registrationId, 'semester_number' => $semester])->lockForUpdate()->first() ?? $this->fail('This semester is not billed yet.');
            $left = $bill->amount - (int) LedgerPosting::activeScholarships([$bill->id])->lockForUpdate()->get()->sum('amount');
            if ($amount > $left) $this->fail('Only '.format_currency($left).' of the semester bill is not covered by a scholarship yet.');
            $this->checkFree($registration, $amount);
            $posting = $this->record('scholarship', $bill->id, $amount, $date, $narration, $userId);
            $posting->update(['journal_entry_id' => $this->ledger->postDiscount($registration, $amount, $date, $narration, $userId, $posting)->id]);

            return $posting->id;
        });
    }

    public function fine(int $registrationId, int $amount, string $date, string $narration, ?int $userId): int
    {
        return DB::transaction(function () use ($registrationId, $amount, $date, $narration, $userId) {
            $registration = ProgramEnrollment::whereKey($registrationId)->lockForUpdate()->firstOrFail();
            $posting = $this->record('student_fine', $registrationId, $amount, $date, $narration, $userId);
            $posting->update(['journal_entry_id' => $this->ledger->postFine($registration, $amount, $date, $narration, $userId, $posting)->id]);

            return $posting->id;
        });
    }

    public function reverse(int $postingId, string $narration, ?int $userId): void
    {
        DB::transaction(function () use ($postingId, $narration, $userId) {
            $posting = LedgerPosting::whereIn('purpose', ['scholarship', 'student_fine'])->findOrFail($postingId);
            $bill = $posting->purpose === 'scholarship' ? SemesterBill::findOrFail($posting->source_id) : null;
            // The registration is locked first, as everywhere else, so that two changes cannot wait for each other.
            $registration = ProgramEnrollment::withTrashed()->whereKey($bill?->registration_id ?? $posting->source_id)->lockForUpdate()->firstOrFail();
            $posting = LedgerPosting::whereKey($postingId)->lockForUpdate()->firstOrFail();
            if ($posting->reversal_entry_id) $this->fail('This entry is already reversed.');
            if (! $bill) $this->checkFree($registration, $posting->amount);
            $entry = $this->ledger->postAdjustment($registration, $posting->amount, today()->toDateString(), mb_substr($narration, 0, 255), $userId, $bill ? 'FEE-DISCOUNT' : 'STUDENT-FINE', $bill ? 'debit' : 'credit', $bill?->semester_number, $posting);
            $posting->update(['reversal_entry_id' => $entry->id]);
        });
    }

    /** The amount must be unpaid and not on an unpaid challan, which could not be collected any more. */
    private function checkFree(ProgramEnrollment $registration, int $amount): void
    {
        // Locking reads see changes that were committed after the calling module's transaction began.
        $totals = DB::table('journal_lines')->where('ledger_account_id', $this->ledger->ensureStudentAccount($registration)->id)->lockForUpdate()->selectRaw('COALESCE(SUM(debit), 0) - COALESCE(SUM(credit), 0) AS balance')->first();
        $balance = (int) $totals->balance;
        if ($amount > $balance) $this->fail('Only '.format_currency(max(0, $balance)).' is unpaid, so '.format_currency($amount).' cannot be taken off.');
        $open = (int) $registration->challans()->whereNotNull('ledger_amount')->where('status', 'unpaid')->lockForUpdate()->sum('ledger_amount');
        if ($amount > $balance - $open) $this->fail('An unpaid challan already asks for this money. Cancel the challan, try again, and then generate it again.');
    }

    private function record(string $purpose, int $sourceId, int $amount, string $date, string $narration, ?int $userId): LedgerPosting
    {
        return LedgerPosting::create(['purpose' => $purpose, 'source_id' => $sourceId, 'posted_on' => $date, 'amount' => $amount, 'narration' => $narration, 'created_by' => $userId]);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['ledger' => $message]);
    }
}
