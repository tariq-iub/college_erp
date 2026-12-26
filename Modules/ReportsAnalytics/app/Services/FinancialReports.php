<?php

namespace Modules\ReportsAnalytics\Services;

use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\FinanceFigures;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\ReportsAnalytics\Support\Report;

/** Reports built from Finance's published figures. They change nothing in the ledger. */
class FinancialReports
{
    public function __construct(private FinanceFigures $figures, private FeeClearance $fees, private RegistrationRoster $registrations, private StudentDirectory $students, private ProgramCatalog $programs) {}

    public function defaulters(?int $programId): Report
    {
        $programs = $this->programs->offerings();
        $registrations = $this->registrations->forPrograms($programId ? [$programId] : $programs->keys()->all())->where('status', '!=', 'pending');
        $owing = [];
        foreach (array_chunk($registrations->keys()->all(), 500) as $ids) $owing += array_filter($this->fees->check($ids), fn ($fee) => $fee->arrears > 0);
        uasort($owing, fn ($a, $b) => $b->arrears <=> $a->arrears);
        $names = $this->students->profiles($registrations->only(array_keys($owing))->pluck('student_id')->unique()->values()->all());
        $rows = [];
        foreach ($owing as $id => $fee) {
            $registration = $registrations[$id];
            $student = $names[$registration->student_id] ?? null;
            $program = $programs->get($registration->session_program_id);
            $rows[] = [$registration->college_roll_number, $student?->name, $student?->father_name, $student?->contact_no, trim($program?->program.' '.$program?->session), ucfirst($registration->status), $fee->arrears, $fee->balance, $fee->overridden ? 'Yes' : 'No'];
        }

        return new Report('Fee Defaulters', 'Students with fees past the due date, largest first.', ['Roll Number', 'Name', 'Father Name', 'Contact', 'Program', 'Status', 'Overdue', 'Total Unpaid', 'Override'], $rows, $rows ? ['Total', null, null, null, null, null, array_sum(array_column($rows, 6)), array_sum(array_column($rows, 7)), null] : null);
    }

    public function collections(string $from, string $to, ?int $programId): Report
    {
        $collections = $this->figures->collections($from, $to)->when($programId, fn ($rows, $id) => $rows->where('session_program_id', $id));
        $programs = $this->programs->offerings();
        $registrations = $this->registrations->forPrograms($collections->pluck('session_program_id')->unique()->values()->all());
        $names = $this->students->names($registrations->only($collections->pluck('registration_id')->all())->pluck('student_id')->unique()->values()->all());
        $rows = $collections->map(function ($payment) use ($programs, $registrations, $names) {
            $registration = $registrations->get($payment->registration_id);
            $program = $programs->get($payment->session_program_id);

            return [$payment->date, $payment->challan_no, $registration?->college_roll_number, $registration ? $names[$registration->student_id]->name ?? null : null, trim($program?->program.' '.$program?->session), $payment->bank ?? 'Not Recorded', $payment->deposit_slip_no, $payment->fine, $payment->amount];
        })->values()->all();

        return new Report('Fee Collection', $this->period($from, $to).' By deposit date. The amount includes the fine.', ['Date', 'Challan', 'Roll Number', 'Student', 'Program', 'Bank', 'Deposit Slip', 'Fine', 'Amount'], $rows, $rows ? ['Total', null, null, null, null, null, null, array_sum(array_column($rows, 7)), array_sum(array_column($rows, 8))] : null);
    }

    public function incomeAndExpenditure(string $from, string $to): Report
    {
        $accounts = $this->figures->accounts($from, $to);
        $income = $accounts->where('type', 'income')->map(fn ($account) => ['Income', $account->name, $account->credit - $account->debit])->values()->all();
        $expense = $accounts->where('type', 'expense')->map(fn ($account) => ['Expenditure', $account->name, $account->debit - $account->credit])->values()->all();
        $net = array_sum(array_column($income, 2)) - array_sum(array_column($expense, 2));

        return new Report('Income and Expenditure', $this->period($from, $to).' Fees count when a challan is issued, not when it is paid.', ['Type', 'Account', 'Amount'], [...$income, ...$expense], $income || $expense ? [$net < 0 ? 'Deficit' : 'Surplus', null, abs($net)] : null);
    }

    public function trialBalance(string $to): Report
    {
        $rows = $this->figures->accounts(null, $to)->map(function ($account) {
            $balance = $account->debit - $account->credit;

            return [$account->code === 'STUDENTS' ? null : $account->code, $account->name, ucfirst($account->type), max(0, $balance), max(0, -$balance)];
        })->filter(fn ($row) => $row[3] || $row[4])->values()->all();

        return new Report('Trial Balance', 'Balances of all posted entries up to '.format_date($to).'.', ['Code', 'Account', 'Type', 'Debit', 'Credit'], $rows, $rows ? ['Total', null, null, array_sum(array_column($rows, 3)), array_sum(array_column($rows, 4))] : null);
    }

    private function period(string $from, string $to): string
    {
        return format_date($from).' to '.format_date($to).'.';
    }
}
