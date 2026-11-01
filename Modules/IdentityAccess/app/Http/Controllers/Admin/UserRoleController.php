<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SyncUserRolesRequest;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\RbacCacheService;
use Modules\IdentityAccess\Services\SuperAdminGuard;
use Illuminate\Support\Facades\DB;

class UserRoleController extends Controller
{
 public function edit(User $user){return view('admin.users.roles',['user'=>$user->load('roles'),'roles'=>Role::where('is_active',true)->orderBy('name')->get()]);}
 public function update(SyncUserRolesRequest $r, User $user, AuditService $audit, RbacCacheService $cache, SuperAdminGuard $superAdminGuard){
  DB::transaction(function()use($r,$user,$audit,$cache,$superAdminGuard){
   $before=$user->roles()->pluck('roles.id')->all();$after=$r->input('roles',[]);
   $superId=Role::where('slug',config('rbac.super_admin_slug'))->value('id');
   if($superId && in_array($superId,$before,true) && !in_array($superId,$after,true)) $superAdminGuard->assertUserMayLoseSuperAdmin($user);
   $user->roles()->sync($after);$cache->forgetUser($user);
   $audit->log('user_roles_synced','User roles synchronized.',$user,['old_role_ids'=>$before,'new_role_ids'=>$after]);
   foreach(array_diff($after,$before) as $roleId) $audit->log('role_assigned_to_user','Role assigned to user.',$user,['role_id'=>$roleId]);
   foreach(array_diff($before,$after) as $roleId) $audit->log('role_removed_from_user','Role removed from user.',$user,['role_id'=>$roleId]);
  });
  return redirect()->route('admin.users.show',$user)->with('success','Roles updated.');
 }
}
