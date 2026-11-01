<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SyncRoleMenusRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return ['menus'=>['array'],'menus.*'=>['integer',Rule::exists('menus','id')->whereNull('deleted_at')]]; }}
