<?php

namespace Modules\DataLibrary\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExpenseHeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $head = $this->route('expense_head');
        return [
            'code' => ['required', 'string', 'max:255', Rule::unique('expense_heads', 'code')->ignore($head?->id), Rule::unique('ledger_accounts', 'code')->ignore($head?->ledger_account_id)],
            'name' => ['required', 'string', 'max:255', Rule::unique('expense_heads', 'name')->ignore($head?->id)],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
