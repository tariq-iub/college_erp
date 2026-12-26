<?php

namespace Modules\Academics\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Academics\Models\AffiliationRecord;

class AffiliationRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Menu access is enforced by the route middleware.
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(AffiliationRecord::TYPES))],
            'status' => ['required', Rule::in(array_keys(AffiliationRecord::STATUSES))],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'valid_from' => ['nullable', 'required_if:status,approved', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'renewal_due_on' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'approved_seats' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'fee_paid' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'remarks' => ['nullable', 'string', 'max:5000'],
            'letter' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return ['valid_from.required_if' => 'Enter the date from which the approval is valid.'];
    }
}
