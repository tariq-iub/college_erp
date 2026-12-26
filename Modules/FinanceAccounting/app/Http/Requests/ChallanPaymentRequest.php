<?php

namespace Modules\FinanceAccounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChallanPaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'deposited_on' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today', 'after_or_equal:'.$this->route('challan')->issue_date->toDateString()],
            'bank_id' => ['nullable', 'integer', Rule::exists('banks', 'id')->where('is_active', true)->withoutTrashed(), 'required_with:deposit_slip_no'],
            'deposit_slip_no' => ['nullable', 'string', 'max:100', Rule::unique('fee_challans')->where('bank_id', $this->input('bank_id'))],
            'waive_fine' => ['nullable', 'boolean'],
            'fine_waiver_reason' => ['exclude_unless:waive_fine,1', 'required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'deposited_on.after_or_equal' => 'The deposit date cannot be before the challan was issued.',
            'deposit_slip_no.unique' => 'This deposit slip is already recorded for another challan.',
        ];
    }
}
