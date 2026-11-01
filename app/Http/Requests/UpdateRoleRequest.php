<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateRoleRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { $id=$this->route('role')?->id; return [
  'name'=>['required','string','max:100',Rule::unique('roles','name')->ignore($id)],
  'slug'=>['required','string','max:100','alpha_dash',Rule::unique('roles','slug')->ignore($id)],
  'description'=>['nullable','string','max:1000'],
  'is_active'=>['required','boolean'],
 ];}}
