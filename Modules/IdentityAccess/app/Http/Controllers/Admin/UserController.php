<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\RbacCacheService;
use Modules\IdentityAccess\Services\SuperAdminGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
 public function index(Request $r){
  $users=User::with('roles')->when($r->boolean('show_deleted'), fn($q)=>$q->withTrashed())->when($r->q,fn($q,$v)=>$q->where(fn($x)=>$x->where('name','like',"%$v%")->orWhere('email','like',"%$v%")))->latest()->paginate((int) setting('rows_per_page', 15))->withQueryString();
  return view('admin.users.index',compact('users'));
 }
 public function restore(int $id, AuditService $audit){$user=User::onlyTrashed()->findOrFail($id); $user->restore(); $audit->log('user_restored','User restored.',$user); return back()->with('success','User restored.');}
 public function create(){ return view('admin.users.form',['user'=>new User,'roles'=>Role::where('is_active',true)->orderBy('name')->get()]);}
 public function store(StoreUserRequest $r, AuditService $audit){
  $user=DB::transaction(function()use($r,$audit){
   $data=$r->safe()->except('roles'); $user=User::create($data);
   $assigned=$r->input('roles',[]); $user->roles()->sync($assigned);
   $audit->log('user_created','User created.',$user,['roles'=>$assigned]);
   foreach($assigned as $roleId) $audit->log('role_assigned_to_user','Role assigned to user.',$user,['role_id'=>$roleId]);
   return $user;
  });
  return redirect()->route('admin.users.show',$user)->with('success','User created.');
 }
 public function show(User $user){$user->load('roles');return view('admin.users.show',compact('user'));}
 public function edit(User $user){return view('admin.users.form',['user'=>$user,'roles'=>Role::where('is_active',true)->orderBy('name')->get()]);}
 public function update(UpdateUserRequest $r, User $user, AuditService $audit, RbacCacheService $cache, SuperAdminGuard $superAdminGuard){
  DB::transaction(function()use($r,$user,$audit,$cache,$superAdminGuard){
   if($user->is_active && !$r->boolean('is_active')) $superAdminGuard->assertUserMayLoseSuperAdmin($user);
   $before=$user->only(['name','email','is_active']);
   $beforeRoles=$user->roles()->pluck('roles.id')->all(); $afterRoles=$r->input('roles',[]);
   $superId=Role::where('slug',config('rbac.super_admin_slug'))->value('id');
   if($superId && in_array($superId,$beforeRoles,true) && !in_array($superId,$afterRoles,true)) $superAdminGuard->assertUserMayLoseSuperAdmin($user);
   $data=$r->safe()->except(['roles','password']);
   if($r->filled('password')) $data['password']=$r->password;
   $user->update($data); $user->roles()->sync($afterRoles); $cache->forgetUser($user);
   $audit->log('user_updated','User updated.',$user,['old'=>$before,'new'=>$user->only(['name','email','is_active']),'roles'=>$afterRoles]);
   foreach(array_diff($afterRoles,$beforeRoles) as $roleId) $audit->log('role_assigned_to_user','Role assigned to user.',$user,['role_id'=>$roleId]);
   foreach(array_diff($beforeRoles,$afterRoles) as $roleId) $audit->log('role_removed_from_user','Role removed from user.',$user,['role_id'=>$roleId]);
   if((bool)$before['is_active'] !== (bool)$user->is_active) $audit->log($user->is_active?'user_activated':'user_deactivated',$user->is_active?'User activated.':'User deactivated.',$user);
  });
  return redirect()->route('admin.users.show',$user)->with('success','User updated.');
 }
 public function destroy(User $user, AuditService $audit, SuperAdminGuard $superAdminGuard){
  abort_if(auth()->id()===$user->id,422,'You cannot delete your own account.');
  $superAdminGuard->assertUserMayLoseSuperAdmin($user);
  $audit->log('user_deleted','User deleted.',$user); $user->delete();
  return redirect()->route('admin.users.index')->with('success','User deleted.');
 }
}
