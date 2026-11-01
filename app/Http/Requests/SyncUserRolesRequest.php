<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SyncUserRolesRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return ['roles'=>['array'],'roles.*'=>['integer',Rule::exists('roles','id')->where('is_active',true)]]; }}
