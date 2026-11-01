@php($nav = app(\Modules\IdentityAccess\Services\MenuService::class)->forUser(auth()->user()))
<aside class="sidebar">
 <div class="sidebar-brand">
  <div class="fw-bold fs-5">Institutional RBAC</div>
  <div class="small opacity-75">Laravel 12 Foundation</div>
 </div>
 <nav class="py-3">
  @foreach($nav as $item)
   @include('partials.sidebar-item',['item'=>$item,'level'=>0])
  @endforeach
 </nav>
</aside>
