<?php

namespace Modules\FinanceAccounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LedgerTemplateChargeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['entry_date' => ['required', 'date'], 'template_fingerprint' => ['required', 'string', 'size:64'], 'confirm_repeat' => ['nullable', 'integer', 'min:1'], 'semester_number' => ['nullable', 'integer', 'min:1', 'max:255']];
    }
}
