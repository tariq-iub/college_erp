<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FinanceAccounting\Models\StudentFeePackage;

class FeeInstallmentController extends Controller
{
    public function index(StudentFeePackage $package)
    {
        $package->load([
            'enrollment.student',
            'enrollment.sessionProgram.academicSession',
            'enrollment.sessionProgram.program',
            'items.feeHead',
            'installments',
        ]);

        $wholeTotal = $this->wholeTotal($package);
        $canEdit = ! $package->installments()->where('paid_amount', '>', 0)->exists();
        $initialAmounts = $wholeTotal !== null && $wholeTotal >= 2 ? $this->splitAmount($wholeTotal, 2) : [];

        return view('financeaccounting::installments.index', compact('package', 'wholeTotal', 'canEdit', 'initialAmounts'));
    }

    public function store(Request $request, StudentFeePackage $package): RedirectResponse
    {
        if ($package->installments()->where('paid_amount', '>', 0)->exists()) {
            return back()->with('error', 'Cannot overwrite installments after payments have already been collected.');
        }

        $validated = $request->validate([
            'installments'            => ['required', 'array', 'min:1'],
            'installments.*.title'    => ['required', 'string', 'max:255'],
            'installments.*.due_date' => ['required', 'date'],
            'installments.*.amount'   => ['required', 'integer', 'min:1', 'max:9999999999'],
        ]);

        $target = $this->wholeTotal($package);
        if ($target === null || $target < 1) {
            return back()->withInput()->with('error', 'The package total must be a positive whole number before installments can be saved.');
        }
        $sum = collect($validated['installments'])->sum(fn ($i) => (int) $i['amount']);

        if ($sum !== $target) {
            return back()
                ->withInput()
                ->with('error', "Installment total (" . number_format($sum) . ") must equal package net payable (" . number_format($target) . ").");
        }

        DB::transaction(function () use ($package, $validated) {
            $package->installments()->delete();

            foreach (array_values($validated['installments']) as $index => $row) {
                $package->installments()->create([
                    'installment_no' => $index + 1,
                    'title'          => $row['title'],
                    'due_date'       => $row['due_date'],
                    'amount'         => $row['amount'],
                    'paid_amount'    => 0,
                    'status'         => 'pending',
                ]);
            }
        });

        return redirect()
            ->route('enrollments.show', $package->program_enrollment_id)
            ->with('success', 'Installment schedule saved successfully.');
    }

    private function wholeTotal(StudentFeePackage $package): ?int
    {
        $amount = (string) $package->net_amount;
        return preg_match('/^\d+(?:\.0+)?$/', $amount) ? (int) $amount : null;
    }

    private function splitAmount(int $total, int $count): array
    {
        $amount = intdiv($total, $count);
        $amounts = array_fill(0, $count, $amount);
        $amounts[$count - 1] += $total % $count;
        return $amounts;
    }
}
