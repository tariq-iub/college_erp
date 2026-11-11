@php
    $nav = app(\Modules\IdentityAccess\Services\MenuService::class)->forUser(auth()->user());

    $menuIsActive = function (array $node) use (&$menuIsActive): bool {
        $pattern = $node['route_pattern'] ?? $node['route_name'] ?? null;

        if ($pattern && request()->routeIs($pattern)) {
            return true;
        }

        foreach ($node['children'] ?? [] as $child) {
            if ($menuIsActive($child)) {
                return true;
            }
        }

        return false;
    };
@endphp

<aside class="sidebar" id="sidebar" aria-label="Primary Navigation">
    <div class="sidebar-logo">
        <button type="button" class="erp-drawer-close" aria-label="Close Navigation">
            <i class="ti ti-x" aria-hidden="true"></i>
        </button>
        <a href="{{ route('dashboard') }}" class="logo logo-normal erp-brand" aria-label="{{ config('app.name') }} dashboard">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <a href="{{ route('dashboard') }}" class="logo-small erp-brand-small" aria-label="{{ config('app.name') }} dashboard">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
        </a>
        <a id="toggle_btn" href="javascript:void(0);" class="active" aria-label="Collapse Navigation Menu">
            <i data-feather="chevrons-right" class="feather-16" aria-hidden="true"></i>
        </a>
    </div>

    <div class="sidebar-inner">
        <nav id="sidebar-menu" class="sidebar-menu" aria-label="Authorized Menu">
            <ul>
                <li class="submenu-open">
                    <h2 class="submenu-hdr">Navigation</h2>
                    <ul>
                        @forelse ($nav as $item)
                            @include('partials.sidebar-item', [
                                'item' => $item,
                                'level' => 0,
                                'menuIsActive' => $menuIsActive,
                            ])
                        @empty
                            <li class="sidebar-empty">
                                <i class="ti ti-lock" aria-hidden="true"></i>
                                <span>No menu access assigned</span>
                            </li>
                        @endforelse
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
