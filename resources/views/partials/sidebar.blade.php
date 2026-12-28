@php
    $nav = app(\Modules\IdentityAccess\Services\MenuService::class)->forUser(auth()->user());

    $studentUnreadAnnouncements = auth()->user()?->hasRole('student')
        ? app(\App\Services\AnnouncementService::class)->unreadCountForUser(auth()->user())
        : 0;

    // Prefer an exact destination, then the most specific matching action pattern.
    $activePath = [];
    $bestMatch = -1;
    $findSelection = function ($nodes, array $path = []) use (&$findSelection, &$activePath, &$bestMatch) {
        foreach ($nodes as $node) {
            $branch = [...$path, $node['id']];
            if (count($node['children'] ?? [])) {
                $findSelection($node['children'], $branch);
                continue;
            }
            $name = $node['route_name'] ?? null;
            $pattern = $node['route_pattern'] ?? null;
            if (!$name || !Route::has($name)) continue;
            $score = request()->routeIs($name) ? PHP_INT_MAX
                : ($pattern && request()->routeIs($pattern) ? strlen(str_replace('*', '', $pattern)) : -1);
            if ($score > $bestMatch) {
                $bestMatch = $score;
                $activePath = $branch;
            }
        }
    };
    $findSelection($nav);
    $menuIsActive = fn (array $node): bool => in_array($node['id'], $activePath, true);
@endphp

<aside class="sidebar" id="sidebar" aria-label="Primary Navigation">
    <div class="sidebar-logo">
        <button type="button" class="erp-drawer-close" aria-label="Close Navigation">
            <i class="ti ti-x" aria-hidden="true"></i>
        </button>
        <a href="{{ route(auth()->user()->hasRole('student') ? 'student.dashboard' : 'dashboard') }}" class="logo logo-normal erp-brand" aria-label="CampusOne dashboard">
            <x-brand-logo variant="mark" />
            <span class="erp-brand-text"><x-brand-logo variant="wordmark" /><small>{{ app(\Modules\Settings\Services\SettingsService::class)->institution()?->name }}</small></span>
        </a>
        <a href="{{ route(auth()->user()->hasRole('student') ? 'student.dashboard' : 'dashboard') }}" class="logo-small erp-brand-small" aria-label="{{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }} dashboard">
            <x-brand-logo variant="mark" />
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
                                'studentUnreadAnnouncements' => $studentUnreadAnnouncements,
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
