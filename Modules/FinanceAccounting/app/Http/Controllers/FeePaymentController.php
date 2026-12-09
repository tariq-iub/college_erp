<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\FeePayment;

class FeePaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FeePayment::with([
            'challan',
            'enrollment.student',
            'enrollment.sessionProgram.program',
            'receiver',
        ]);
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhere('reference_no', 'like', "%{$search}%")
                    ->orWhereHas('challan', fn ($cq) => $cq->where('challan_no', 'like', "%{$search}%"))
                    ->orWhereHas('enrollment', function ($eq) use ($search) {
                        $eq->where('registration_no', 'like', "%{$search}%")
                            ->orWhere('roll_no', 'like', "%{$search}%")
                            ->orWhereHas('student', fn ($sq) => $sq->whereNameMatches($search));
                    });
            });
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('financeaccounting::payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $unpaidChallans = FeeChallan::with(['enrollment.student', 'enrollment.sessionProgram.program'])
            ->whereNull('ledger_amount')
            ->whereIn('status', ['unpaid', 'partial'])
            ->latest()
            ->get();

        $selectedChallan = $request->filled('challan_id')
            ? FeeChallan::with(['enrollment.student', 'enrollment.sessionProgram.program', 'items'])->whereNull('ledger_amount')->find($request->challan_id)
            : null;

        return view('financeaccounting::payments.create', compact('unpaidChallans', 'selectedChallan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fee_challan_id' => ['required', 'exists:fee_challans,id'],
            'payment_date'   => ['required', 'date'],
            'amount'         => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:bank,cash,online'],
            'bank_name'      => ['nullable', 'string', 'max:255'],
            'reference_no'   => ['nullable', 'string', 'max:255'],
            'remarks'        => ['nullable', 'string', 'max:1000'],
        ]);

        $challan = FeeChallan::with(['items.installment', 'enrollment.feePackage'])->findOrFail($validated['fee_challan_id']);
        if ($challan->ledger_amount !== null) return back()->with('error', 'Ledger challans must be paid from Student Ledgers.');

        if ((float) $validated['amount'] > round($challan->balance, 2)) {
            return back()
                ->withInput()
                ->with('error', 'Payment amount cannot exceed remaining challan balance (' . number_format($challan->balance, 2) . ').');
        }

        $payment = DB::transaction(function () use ($validated, $challan) {
            $amount = (float) $validated['amount'];
            $receiptNo = 'RCP-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));

            $payment = FeePayment::create([
                'receipt_no'            => $receiptNo,
                'fee_challan_id'        => $challan->id,
                'program_enrollment_id' => $challan->program_enrollment_id,
                'payment_date'          => $validated['payment_date'],
                'amount'                => $amount,
                'payment_method'        => $validated['payment_method'],
                'bank_name'             => $validated['bank_name'] ?? null,
                'reference_no'          => $validated['reference_no'] ?? null,
                'received_by'           => Auth::id(),
                'remarks'               => $validated['remarks'] ?? null,
            ]);

            // 1. Reconcile Challan
            $newChallanPaid = (float) $challan->paid_amount + $amount;
            $challanStatus = $newChallanPaid >= (float) $challan->total_amount ? 'paid' : 'partial';
            $challan->update([
                'paid_amount' => $newChallanPaid,
                'status'      => $challanStatus,
            ]);

            // 2. Allocate payment across linked installments
            $remainingToAllocate = $amount;
            foreach ($challan->items as $item) {
                if ($remainingToAllocate <= 0) {
                    break;
                }
                $inst = $item->installment;
                if (! $inst) {
                    continue;
                }

                $instDue = max(0, (float) $inst->amount - (float) $inst->paid_amount);
                $applied = min($remainingToAllocate, $instDue);
                $newInstPaid = (float) $inst->paid_amount + $applied;

                $inst->update([
                    'paid_amount' => $newInstPaid,
                    'status'      => $newInstPaid >= (float) $inst->amount ? 'paid' : 'partial',
                ]);

                $remainingToAllocate -= $applied;
            }

            // 3. Reconcile Master StudentFeePackage
            if ($package = $challan->enrollment?->feePackage) {
                $totalPackagePaid = $package->installments()->sum('paid_amount');
                $package->update([
                    'paid_amount' => $totalPackagePaid,
                    'status'      => $totalPackagePaid >= (float) $package->net_amount ? 'paid' : ($totalPackagePaid > 0 ? 'partial' : 'unpaid'),
                ]);
            }

            return $payment;
        });

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('success', 'Payment recorded and student ledger updated.');
    }

    public function show(FeePayment $payment)
    {
        return redirect()->route('payments.receipt', $payment);
    }

    public function receipt(FeePayment $payment)
    {
        $payment->load([
            'challan.items',
            'enrollment.student',
            'enrollment.sessionProgram.academicSession',
            'enrollment.sessionProgram.program',
            'receiver',
        ]);

        return view('financeaccounting::payments.receipt', compact('payment'));
    }

    public function destroy(FeePayment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment) {
            $challan = $payment->challan()->with(['items.installment', 'enrollment.feePackage'])->first();
            $amount = (float) $payment->amount;

            $payment->delete();

            if ($challan) {
                $newChallanPaid = max(0, (float) $challan->paid_amount - $amount);
                $challan->update([
                    'paid_amount' => $newChallanPaid,
                    'status'      => $newChallanPaid <= 0 ? 'unpaid' : 'partial',
                ]);

                $toReverse = $amount;
                foreach ($challan->items->reverse() as $item) {
                    if ($toReverse <= 0 || ! $item->installment) {
                        continue;
                    }
                    $inst = $item->installment;
                    $deduct = min($toReverse, (float) $inst->paid_amount);
                    $newInstPaid = max(0, (float) $inst->paid_amount - $deduct);

                    $inst->update([
                        'paid_amount' => $newInstPaid,
                        'status'      => $newInstPaid <= 0 ? 'challan_generated' : 'partial',
                    ]);
                    $toReverse -= $deduct;
                }

                if ($package = $challan->enrollment?->feePackage) {
                    $totalPackagePaid = $package->installments()->sum('paid_amount');
                    $package->update([
                        'paid_amount' => $totalPackagePaid,
                        'status'      => $totalPackagePaid <= 0 ? 'unpaid' : 'partial',
                    ]);
                }
            }
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment reversed and balances recalculated.');
    }
}
