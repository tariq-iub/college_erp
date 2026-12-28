<?php

namespace Modules\FinanceAccounting\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\JournalLine;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'intake') {
            $active = ProgramEnrollment::where('status', 'active');
            $data = [
                'enrolled' => (clone $active)->distinct()->count('student_id'),
                'seats' => $active->selectRaw('session_program_id, count(*) as total')->groupBy('session_program_id')->pluck('total', 'session_program_id')->all(),
                'new' => ProgramEnrollment::whereBetween('enrollment_date', [today()->startOfMonth(), now()])->count(),
            ];
            if ($context['recent'] ?? false) {
                $rows = ProgramEnrollment::latest('enrollment_date')->latest('id')->limit(6)->get();
                $names = app(StudentDirectory::class)->names($rows->pluck('student_id')->all());
                $data['registrations'] = $rows->map(fn ($r) => [$r->id, $names[$r->student_id]->name ?? '—',
                    $r->college_roll_number, format_date($r->enrollment_date), $r->status])->all();
            }

            return $data;
        }

        $lines = JournalLine::join('journal_entries as j', 'j.id', '=', 'journal_lines.journal_entry_id')
            ->join('ledger_accounts as a', 'a.id', '=', 'journal_lines.ledger_account_id')
            ->whereNotNull('j.posted_at')->whereNotNull('a.student_registration_id');
        if ($panel === 'personal') {
            $student = app(StudentDirectory::class)->idForUser($userId);
            $registrations = ProgramEnrollment::where('student_id', $student);
            $registration = (clone $registrations)->orderByRaw("case when status = 'active' then 0 else 1 end")->latest('id')->first();
            $lines->whereIn('a.student_registration_id', (clone $registrations)->select('id'));
            $totals = (clone $lines)->selectRaw("sum(debit) as billed, sum(credit) as credited,
                sum(case when j.entry_type = 'payment' then credit else 0 end) as paid")->toBase()->first();
            $summary = ['billed' => (int) $totals->billed, 'credited' => (int) $totals->credited, 'paid' => (int) $totals->paid];
            $summary['balance'] = $summary['billed'] - $summary['credited'];
            $recent = $lines->latest('journal_lines.id')->limit(5)->toBase()->get(['j.narration', 'debit', 'credit'])->all();
            $open = FeeChallan::whereIn('program_enrollment_id', $registrations->select('id'))->whereIn('status', ['unpaid', 'partial']);
            $unpaidCount = (clone $open)->count();
            $latestChallan = (clone $open)->latest('id')->value('id');
            $unpaid = $open->orderBy('due_date')->limit(5)->get()->map(fn ($c) => (object) [
                'id' => $c->id, 'challan_no' => $c->challan_no, 'balance' => $c->balance, 'due_date' => $c->due_date?->toDateString(),
            ])->all();
            $registration = $registration ? (object) $registration->only(['id', 'college_roll_number', 'status', 'session_program_id']) : null;

            return compact('registration', 'summary', 'recent', 'unpaid', 'unpaidCount', 'latestChallan');
        }

        $paid = FeeChallan::where('fee_challans.status', 'paid');
        $open = FeeChallan::whereIn('status', ['unpaid', 'partial']);
        $date = 'date(coalesce(deposited_on, paid_at))';
        $data = [];
        if ($context['ledger']) {
            $totals = (clone $lines)->selectRaw('sum(debit) as debits, sum(credit) as credits')->toBase()->first();
            $data['balance'] = (int) $totals->debits - (int) $totals->credits;
        }
        if ($context['challans']) {
            $data['collected'] = (clone $paid)->sum('paid_amount');
        }
        if ($panel === 'trend') {
            // One aggregate per series, including the opening balance before the six-month window.
            $payments = $balances = $dates = $cutoffs = [];
            foreach (range(5, 0) as $i) {
                $start = today()->startOfMonth()->subMonths($i);
                $end = min($start->copy()->endOfMonth(), now())->toDateString();
                $payments[] = "sum(case when $date between ? and ? then paid_amount else 0 end) as m$i";
                $balances[] = "sum(case when j.entry_date <= ? then debit else 0 end) as d$i, sum(case when j.entry_date <= ? then credit else 0 end) as c$i";
                $dates[] = $start->toDateString();
                $dates[] = $end;
                $cutoffs[] = $end;
                $cutoffs[] = $end;
            }
            $p = $paid->selectRaw(implode(',', $payments), $dates)->toBase()->first();
            $b = $lines->selectRaw(implode(',', $balances), $cutoffs)->toBase()->first();
            foreach (range(5, 0) as $i) {
                $data['trend'][] = [today()->startOfMonth()->subMonths($i)->format('M Y'), (float) $p->{"m$i"}, $b->{"d$i"} - $b->{"c$i"}];
            }

            return $data;
        }
        if ($context['ledger']) {
            $data['entries'] = JournalEntry::whereNotNull('posted_at')->whereHas('lines.account', fn ($q) => $q->whereNotNull('student_registration_id'))
                ->withSum('lines', 'debit')->withSum('lines', 'credit')->latest('id')->limit(6)->get()->toArray();
        }
        if (! $context['challans']) {
            return $data;
        }
        $data['today'] = (clone $paid)->whereRaw("$date = ?", [today()->toDateString()])->sum('paid_amount');
        $data['month'] = (clone $paid)->whereRaw("$date between ? and ?", [today()->startOfMonth()->toDateString(), today()->toDateString()])->sum('paid_amount');
        $data['pending'] = (clone $open)->selectRaw('sum(total_amount) - sum(paid_amount) as due')->value('due') ?? 0;
        $data['overdue'] = (clone $open)->whereDate('due_date', '<', today())->selectRaw('sum(total_amount) - sum(paid_amount) as due')->value('due') ?? 0;
        $data['paidCount'] = (clone $paid)->count();
        $data['pendingCount'] = (clone $open)->count();
        $catalog = app(ProgramCatalog::class)->offerings();
        $groups = (clone $paid)->join('program_enrollments as e', 'e.id', '=', 'fee_challans.program_enrollment_id')
            ->selectRaw('e.session_program_id, sum(paid_amount) as collected')->groupBy('e.session_program_id')->orderByDesc('collected')->limit(8)->toBase()->get();
        $data['groups'] = $groups->map(fn ($g) => [($catalog[$g->session_program_id]->program ?? '—').' · '.($catalog[$g->session_program_id]->session ?? '—'), $g->collected])->all();
        $pending = $open->with('enrollment')->orderBy('due_date')->limit(8)->get();
        $settled = $paid->with('enrollment')->orderByRaw("$date desc")->limit(6)->get();
        $people = app(StudentDirectory::class)->profiles($pending->concat($settled)->pluck('enrollment.student_id')->filter()->unique()->all());
        foreach (['followUp' => $pending, 'settled' => $settled] as $key => $items) {
            $data[$key] = $items->map(function ($c) use ($people) {
                $person = $people[$c->enrollment?->student_id] ?? null;

                return [$c->id, $c->challan_no, $person?->name, $person?->cnic, $c->status === 'paid' ? $c->paid_amount : $c->balance,
                    $c->status === 'paid' ? ($c->deposited_on ?? $c->paid_at?->toDateString()) : $c->due_date?->toDateString(), $c->enrollment?->id, $c->ledger_amount];
            })->all();
        }

        return $data;
    }
}
