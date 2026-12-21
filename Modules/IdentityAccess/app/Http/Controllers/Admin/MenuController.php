<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\MenuService;

class MenuController extends Controller
{
 public function index(Request $request, MenuService $service){$search=$request->query('search'); $search=is_string($search) ? trim($search) : ''; $tree=$service->fullTree($search, $request->boolean('show_deleted')); $page=max(1, (int) $request->query('page', 1)); $perPage=(int) setting('rows_per_page', 15); $tree=new LengthAwarePaginator($tree->forPage($page, $perPage)->values(), $tree->count(), $perPage, $page, ['path'=>$request->url(), 'query'=>$request->query()]); return view('admin.menus.index',compact('tree','search'));}
 public function restore(int $id, AuditService $audit){$menu=Menu::onlyTrashed()->findOrFail($id); $menu->restore(); $audit->log('menu_restored','Menu restored.',$menu); return back()->with('success','Menu restored.');}
 public function create(){return view('admin.menus.form',['menu'=>new Menu,'parents'=>Menu::orderBy('name')->get(),'icons'=>$this->bootstrapIcons()]);}
 public function store(StoreMenuRequest $r, AuditService $audit){$menu=Menu::create($r->validated());$audit->log('menu_created','Menu created.',$menu);return redirect()->route('admin.menus.index')->with('success','Menu created.');}
 public function show(Menu $menu){$menu->load(['roles','parent']);return view('admin.menus.show',compact('menu'));}
 public function edit(Menu $menu){return view('admin.menus.form',['menu'=>$menu,'parents'=>Menu::whereKeyNot($menu->id)->orderBy('name')->get(),'icons'=>$this->bootstrapIcons()]);}
 public function update(UpdateMenuRequest $r, Menu $menu, AuditService $audit){$old=$menu->toArray();$menu->update($r->validated());$audit->log('menu_updated','Menu updated.',$menu,['old'=>$old,'new'=>$menu->fresh()->toArray()]);return redirect()->route('admin.menus.index')->with('success','Menu updated.');}
 public function destroy(Menu $menu, AuditService $audit){abort_if($menu->children()->exists(),422,'Move or delete child menus first.');$audit->log('menu_deleted','Menu deleted.',$menu);$menu->delete();return redirect()->route('admin.menus.index')->with('success','Menu deleted.');}

 private function bootstrapIcons(): array
 {
  $css = file_get_contents(public_path('assets/plugins/icons/bootstrap/bootstrap-icons.min.css'));
  preg_match_all('/\.((?:bi-)[a-z0-9-]+)::?before\s*\{/i', $css, $matches);
  $icons = array_values(array_unique($matches[1]));
  sort($icons, SORT_NATURAL);
  return $icons;
 }
}
