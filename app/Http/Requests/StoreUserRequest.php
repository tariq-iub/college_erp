<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return [
  'name'=>['required','string','max:255'],
  'email'=>['required','email','max:255','unique:users,email'],
  'password'=>['required','string','min:12','confirmed'],
  'is_active'=>['required','boolean'],
  'roles'=>['array'], 'roles.*'=>['integer', Rule::exists('roles','id')->where('is_active',true)],
 ];}}
