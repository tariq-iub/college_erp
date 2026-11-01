<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateMenuRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { $menu=$this->route('menu'); return [
  'parent_id'=>['nullable','integer','exists:menus,id',Rule::notIn([$menu?->id])],
  'name'=>['required','string','max:100'],
  'slug'=>['required','string','max:100','alpha_dash',Rule::unique('menus','slug')->ignore($menu?->id)],
  'route_name'=>['nullable','string','max:255'],
  'route_pattern'=>['nullable','string','max:255'],
  'icon'=>['nullable','string','max:100'],
  'sort_order'=>['required','integer','min:0'],
  'is_active'=>['required','boolean'],
  'is_visible'=>['required','boolean'],
 ];}
 public function withValidator($validator): void {
  $validator->after(function($v) {
   $menu=$this->route('menu'); $parentId=$this->integer('parent_id') ?: null;
   if(!$menu || !$parentId) return;
   $seen=[]; $current=\Modules\IdentityAccess\Models\Menu::find($parentId);
   while($current){ if($current->id===$menu->id){$v->errors()->add('parent_id','A menu cannot be moved under one of its descendants.');break;}
    if(in_array($current->id,$seen,true)) break; $seen[]=$current->id; $current=$current->parent; }
  });
 }}
