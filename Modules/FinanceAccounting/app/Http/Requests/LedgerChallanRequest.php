<?php
namespace Modules\FinanceAccounting\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class LedgerChallanRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['amount' => ['required', 'integer', 'min:1', 'max:9999999999'], 'due_date' => ['required', 'date', 'after_or_equal:today'], 'narration' => ['required', 'string', 'max:255']]; }
}
