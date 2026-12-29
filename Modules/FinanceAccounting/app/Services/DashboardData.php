<?php

namespace Modules\FinanceAccounting\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\FeeChallanItem;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\JournalLine;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if (in_array($panel, ['growth', 'revenue', 'events'], true)) {
            return $this->$panel($userId, $context);
        }
        if ($panel === 'intake') {
            $active = ProgramEnrollment::where('status', 'active');
            $data = [
                'enrolled' => (clone $active)->distinct()->count('student_id'),
                'seats' => $active->selectRaw('session_program_id, count(*) as total')->groupBy('session_program_id')->pluck('total', 'session_program_id')->all(),
                'new' => ProgramEnrollment::whereBetween('enrollment_date', [today()->startOfMonth(), now()])->count(),
                'newLastMonth' => ProgramEnrollment::whereBetween('enrollment_date', [today()->startOfMonth()->subMonth(), today()->subMonthNoOverflow()->endOfDay()])->count(),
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
            $data += $this->standing($open, $context['since'] ?? null);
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
        $data['paidCount'] = (clone $paid)->count();
        $data['pendingCount'] = (clone $open)->count();
        $data['heads'] = FeeChallanItem::join('fee_challans as c', 'c.id', '=', 'fee_challan_items.fee_challan_id')->where('c.status', 'paid')->whereNull('c.deleted_at')
            ->selectRaw('fee_challan_items.description, sum(fee_challan_items.amount) as collected')->groupBy('fee_challan_items.description')->orderByDesc('collected')->limit(6)
            ->toBase()->get()->map(fn ($head) => [$head->description, (float) $head->collected])->all();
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

    /** Amounts billed, overdue, and collected since a date. */
    private function standing($open, ?string $since): array
    {
        $billed = FeeChallan::whereIn('status', ['paid', 'unpaid', 'partial'])->sum('total_amount');
        $overdue = (clone $open)->whereDate('due_date', '<', today())->selectRaw('count(*) as total, sum(total_amount) - sum(paid_amount) as due')->toBase()->first();
        $data = ['billed' => (float) $billed, 'overdue' => (float) $overdue->due, 'overdueCount' => (int) $overdue->total];
        if ($since) {
            $data['sessionCollected'] = (float) FeeChallan::where('status', 'paid')->whereRaw('date(coalesce(deposited_on, paid_at)) >= ?', [$since])->sum('paid_amount');
        }

        return $data;
    }

    /** Registrations by day since a date, and the number before it. */
    private function growth(int $userId, array $context): array
    {
        return [
            'before' => ProgramEnrollment::whereDate('enrollment_date', '<', $context['from'])->count(),
            'daily' => ProgramEnrollment::whereDate('enrollment_date', '>=', $context['from'])->whereDate('enrollment_date', '<=', $context['to'])
                ->selectRaw('date(enrollment_date) as day, count(*) as total')->groupByRaw('date(enrollment_date)')->toBase()->pluck('total', 'day')->map(fn ($total) => (int) $total)->all(),
        ];
    }

    /** Posted income and expenditure by day, from the general ledger. */
    private function revenue(int $userId, array $context): array
    {
        $daily = [];
        $rows = JournalLine::join('journal_entries as j', 'j.id', '=', 'journal_lines.journal_entry_id')->join('ledger_accounts as a', 'a.id', '=', 'journal_lines.ledger_account_id')
            ->whereNotNull('j.posted_at')->whereIn('a.type', ['income', 'expense'])->whereDate('j.entry_date', '>=', $context['from'])->whereDate('j.entry_date', '<=', $context['to'])
            ->selectRaw('date(j.entry_date) as day, a.type as kind, sum(credit) - sum(debit) as net')->groupByRaw('date(j.entry_date), a.type')->toBase()->get();
        foreach ($rows as $row) {
            $daily[$row->day][$row->kind] = $row->kind === 'income' ? (int) $row->net : -(int) $row->net;
        }

        return ['daily' => $daily];
    }

    /** Challan due dates: a student's own, or the number due each day for the office. */
    private function events(int $userId, array $context): array
    {
        $open = FeeChallan::whereIn('status', ['unpaid', 'partial'])->whereDate('due_date', '>=', $context['from'])->whereDate('due_date', '<=', $context['to']);
        if ($context['own'] ?? false) {
            $registrations = ProgramEnrollment::where('student_id', app(StudentDirectory::class)->idForUser($userId))->select('id');

            return ['events' => $open->whereIn('program_enrollment_id', $registrations)->get()
                ->map(fn ($challan) => ['date' => $challan->due_date->toDateString(), 'title' => 'Fee Due · '.$challan->challan_no, 'type' => 'fee'])->all()];
        }

        return ['events' => $open->selectRaw('date(due_date) as day, count(*) as total')->groupByRaw('date(due_date)')->toBase()->get()
            ->map(fn ($row) => ['date' => $row->day, 'title' => $row->total.' '.($row->total == 1 ? 'Challan' : 'Challans').' Due', 'type' => 'fee'])->all()];
    }
}
