<?php

namespace Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Payroll\Services\PayrollService;

/** Approval and payment have their own menu permission, so that a role can prepare payroll without paying it. */
class PayrollApprovalController extends Controller
{
    public function __construct(private PayrollService $payroll) {}

    public function store(Request $request, int $run): RedirectResponse
    {
        $this->payroll->approve($run, $request->user()->id);

        return back()->with('success', 'Payroll approved and posted to the ledger.');
    }

    public function destroy(Request $request, int $run): RedirectResponse
    {
        $this->payroll->reopen($run, $request->validate(['reason' => ['required', 'string', 'max:255']])['reason'], $request->user()->id);

        return back()->with('success', 'Payroll returned to draft.');
    }

    public function pay(Request $request, int $run): RedirectResponse
    {
        $data = $request->validate($this->paymentRules() + ['payslips' => ['required', 'array'], 'payslips.*' => ['integer']], ['payslips.required' => 'Select at least one payslip to pay.']);
        $count = $this->payroll->pay($run, array_map('intval', $data['payslips']), $this->payment($data), $request->user()->id);

        return back()->with('success', 'Payment recorded for '.$count.' '.Str::plural('employee', $count).'.');
    }

    public function payDeductions(Request $request, int $run): RedirectResponse
    {
        $data = $request->validate($this->paymentRules() + ['amount' => ['required', 'integer', 'min:1']]);
        $this->payroll->payDeductions($run, (int) $data['amount'], $this->payment($data), $request->user()->id);

        return back()->with('success', 'Payment of deductions recorded.');
    }

    public function reverse(Request $request, int $run, int $payment): RedirectResponse
    {
        $this->payroll->reversePayment($run, $payment, $request->validate(['reason' => ['required', 'string', 'max:255']])['reason'], $request->user()->id);

        return back()->with('success', 'Payment reversed.');
    }

    private function paymentRules(): array
    {
        return ['paid_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'], 'bank_id' => ['nullable', 'integer'], 'reference' => ['nullable', 'string', 'max:100']];
    }

    private function payment(array $data): array
    {
        return ['paid_on' => $data['paid_on'], 'bank_id' => isset($data['bank_id']) ? (int) $data['bank_id'] : null, 'reference' => $data['reference'] ?? null];
    }
}
