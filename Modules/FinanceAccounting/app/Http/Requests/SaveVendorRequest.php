<?php
namespace Modules\FinanceAccounting\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SaveVendorRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $vendor = $this->route('vendor');
        return ['code'=>['required','string','max:248',Rule::unique('vendors')->ignore($vendor?->id)], 'name'=>['required','string','max:238'], 'phone'=>['nullable','string','max:255'], 'email'=>['nullable','email','max:255'], 'address'=>['nullable','string'], 'ntn_cnic'=>['nullable','string','max:255'], 'is_active'=>['required','boolean']];
    }
}
