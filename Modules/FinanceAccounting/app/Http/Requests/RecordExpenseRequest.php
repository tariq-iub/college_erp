<?php
namespace Modules\FinanceAccounting\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class RecordExpenseRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['expense_date'=>['required','date'],'due_date'=>['nullable','date','after_or_equal:expense_date'],'expense_head_id'=>['required',Rule::exists('expense_heads','id')->where('is_active',true)->whereNull('deleted_at')],'vendor_id'=>['required',Rule::exists('vendors','id')->where('is_active',true)->whereNull('deleted_at')],'bill_reference'=>['nullable','string','max:255'],'amount'=>['required','integer','min:1','max:9999999999'],'narration'=>['required','string']]; }
}
