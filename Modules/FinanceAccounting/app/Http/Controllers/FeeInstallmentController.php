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

        return view('financeaccounting::installments.index', compact('package'));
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
            'installments.*.amount'   => ['required', 'numeric', 'min:0.01'],
        ]);

        $sum = round(collect($validated['installments'])->sum(fn ($i) => (float) $i['amount']), 2);
        $target = round((float) $package->net_amount, 2);

        if (abs($sum - $target) > 0.01) {
            return back()
                ->withInput()
                ->with('error', "Installment total (" . number_format($sum, 2) . ") must equal package net payable (" . number_format($target, 2) . ").");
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
}