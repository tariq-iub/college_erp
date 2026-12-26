<?php
namespace Modules\FinanceAccounting\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class LedgerPostRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['amount' => ['required', 'integer', 'min:1', 'max:9999999999'], 'entry_date' => ['required', 'date'], 'narration' => ['required', 'string', 'max:255'], 'semester_number' => ['nullable', 'integer', 'min:1', 'max:255']]; }
}
