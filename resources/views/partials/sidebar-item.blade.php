@php
 $children = collect($item['children'] ?? []);
 $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
 $active = $pattern ? request()->routeIs($pattern) : false;
 $childActive = $children->contains(fn($c) => !empty($c['route_pattern']) && request()->routeIs($c['route_pattern']));
@endphp
@if($children->isNotEmpty())
 <div class="nav-group-title">{{ $item['name'] }}</div>
 @foreach($children as $child)
  @include('partials.sidebar-item',['item'=>$child,'level'=>$level+1])
 @endforeach
@elseif(!empty($item['route_name']))
 <a class="nav-link {{ $active ? 'active':'' }}" href="{{ route($item['route_name'], $item['route_parameters'] ?? []) }}">
  <i class="bi {{ $item['icon'] ?? 'bi-circle' }} me-2"></i>{{ $item['name'] }}
 </a>
@endif
