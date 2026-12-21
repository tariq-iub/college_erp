<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\SuperAdminGuard;
use Illuminate\Http\Request;

class RoleController extends Controller
{
 public function index(Request $request){$search=$request->query('search'); $search=is_string($search) ? trim($search) : ''; return view('admin.roles.index',['roles'=>Role::withCount(['users','menus'])->when($request->boolean('show_deleted'),fn($q)=>$q->withTrashed())->when($search !== '', fn($q)=>$q->where(fn($q)=>$q->where('name','like',"%{$search}%")->orWhere('slug','like',"%{$search}%")))->orderBy('name')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString()]);}
 public function restore(int $id, AuditService $audit){$role=Role::onlyTrashed()->findOrFail($id); $role->restore(); $audit->log('role_restored','Role restored.',$role); return back()->with('success','Role restored.');}
 public function create(){return view('admin.roles.form',['role'=>new Role]);}
 public function store(StoreRoleRequest $r, AuditService $audit){$role=Role::create($r->validated());$audit->log('role_created','Role created.',$role);return redirect()->route('admin.roles.show',$role)->with('success','Role created.');}
 public function show(Role $role){$role->load(['users','menus']);return view('admin.roles.show',compact('role'));}
 public function edit(Role $role){return view('admin.roles.form',compact('role'));}
 public function update(UpdateRoleRequest $r, Role $role, AuditService $audit, SuperAdminGuard $superAdminGuard){
  if($role->slug===config('rbac.super_admin_slug') && (!$r->boolean('is_active') || $r->string('slug')->toString()!==config('rbac.super_admin_slug'))) $superAdminGuard->assertRoleMayChange($role);
  $old=$role->toArray();$role->update($r->validated());$audit->log('role_updated','Role updated.',$role,['old'=>$old,'new'=>$role->fresh()->toArray()]);
  return redirect()->route('admin.roles.show',$role)->with('success','Role updated.');
 }
 public function destroy(Role $role, AuditService $audit, SuperAdminGuard $superAdminGuard){
  if($role->slug===config('rbac.super_admin_slug')) $superAdminGuard->assertRoleMayChange($role);
  $audit->log('role_deleted','Role deleted.',$role);$role->delete();
  return redirect()->route('admin.roles.index')->with('success','Role deleted.');
 }
}
