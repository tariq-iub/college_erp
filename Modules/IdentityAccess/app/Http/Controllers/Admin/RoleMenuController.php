<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SyncRoleMenusRequest;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\MenuService;
use Modules\IdentityAccess\Services\RbacCacheService;
use Illuminate\Support\Facades\DB;

class RoleMenuController extends Controller
{
 public function edit(Role $role, MenuService $menus){$role->load('menus');return view('admin.roles.menus',['role'=>$role,'tree'=>$menus->fullTree()]);}
 public function update(SyncRoleMenusRequest $r, Role $role, AuditService $audit, RbacCacheService $cache){
  DB::transaction(function()use($r,$role,$audit,$cache){
   $before=$role->menus()->pluck('menus.id')->all();$after=$r->input('menus',[]);
   $role->menus()->sync($after);$cache->forgetRole($role);
   $audit->log('role_menus_synced','Role menu access synchronized.',$role,['old_menu_ids'=>$before,'new_menu_ids'=>$after]);
   foreach(array_diff($after,$before) as $menuId) $audit->log('menu_assigned_to_role','Menu assigned to role.',$role,['menu_id'=>$menuId]);
   foreach(array_diff($before,$after) as $menuId) $audit->log('menu_removed_from_role','Menu removed from role.',$role,['menu_id'=>$menuId]);
  });
  return redirect()->route('admin.roles.show',$role)->with('success','Menu authorization updated.');
 }
}
