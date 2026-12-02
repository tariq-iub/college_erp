<?php
namespace Modules\FinanceAccounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBankRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_code' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'account_title' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:255', Rule::unique('banks', 'account_number')->ignore($this->route('bank')?->id)],
            'is_collection_account' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
