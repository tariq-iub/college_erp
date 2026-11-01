<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreMenuRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return [
  'parent_id'=>['nullable','integer','exists:menus,id'],
  'name'=>['required','string','max:100'],
  'slug'=>['required','string','max:100','alpha_dash','unique:menus,slug'],
  'route_name'=>['nullable','string','max:255'],
  'route_pattern'=>['nullable','string','max:255'],
  'icon'=>['nullable','string','max:100'],
  'sort_order'=>['required','integer','min:0'],
  'is_active'=>['required','boolean'],
  'is_visible'=>['required','boolean'],
 ];}}
