<?php
namespace Modules\FinanceAccounting\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class RecordPaymentVoucherRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['payment_date'=>['required','date'],'amount'=>['required','integer','min:1','max:9999999999'],'payment_method'=>['required','in:cash,bank_transfer,cheque,online'],'bank_id'=>['nullable','required_unless:payment_method,cash',Rule::exists('banks','id')->where('is_active',true)->whereNull('deleted_at')],'reference_number'=>['nullable','string','max:255'],'narration'=>['nullable','string']]; }
}
