@php
    $children = collect($item['children'] ?? []);
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
    $active = $menuIsActive($item);
    $routeName = $item['route_name'] ?? null;
    $hasRoute = $routeName && Route::has($routeName);
    $icon = $item['icon'] ?: 'bi-circle';
    $itemId = 'sidebar-menu-'.$item['id'];
@endphp

@if ($children->isNotEmpty())
    <li @class(['submenu', 'submenu-two' => $level > 0, 'active' => $active])>
        <a href="javascript:void(0);"
           aria-label="{{ $item['name'] }}"
           @class(['subdrop' => $active, 'active' => $active])
           aria-expanded="{{ $active ? 'true' : 'false' }}"
           aria-controls="{{ $itemId }}">
            <i class="bi {{ $icon }} fs-16 me-2" aria-hidden="true"></i>
            <span>{{ $item['name'] }}</span>
            <span class="menu-arrow" aria-hidden="true"></span>
        </a>
        <ul id="{{ $itemId }}" @style(['display: block' => $active])>
            @foreach ($children as $child)
                @include('partials.sidebar-item', [
                    'item' => $child,
                    'level' => $level + 1,
                    'menuIsActive' => $menuIsActive,
                ])
            @endforeach
        </ul>
    </li>
@elseif ($hasRoute)
    <li @class(['active' => $active])>
        <a href="{{ route($routeName, $item['route_parameters'] ?? []) }}"
           aria-label="{{ $item['name'] }}"
           @class(['active' => $active])
           @if ($active) aria-current="page" @endif>
            <i class="bi {{ $icon }} fs-16 me-2" aria-hidden="true"></i>
            <span>{{ $item['name'] }}</span>
        </a>
    </li>
@endif
