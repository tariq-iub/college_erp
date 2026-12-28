@php
    $currentUser = auth()->user();
    $homeRoute = $currentUser->hasRole('student') ? 'student.dashboard' : 'dashboard';
    $avatarUrl = $currentUser->avatarUrl();
    $canMarkAttendance = $currentUser && ! $currentUser->hasRole('student') && Route::has('attendance.self')
        && \Illuminate\Support\Facades\Schema::hasColumn('employees', 'user_id')
        && \Modules\FacultyHR\Models\Employee::where('user_id', $currentUser->id)->where('status', 'active')->exists();
@endphp

<header class="header" aria-label="Application Header">
    <div class="main-header">
        <div class="header-left active">
            <a href="{{ route($homeRoute) }}" class="logo logo-normal erp-brand" aria-label="CampusOne dashboard">
                <x-brand-logo variant="mark" />
                <span class="erp-brand-text"><x-brand-logo variant="wordmark" /><small>{{ app(\Modules\Settings\Services\SettingsService::class)->institution()?->name }}</small></span>
            </a>
            <a href="{{ route($homeRoute) }}" class="logo-small erp-brand-small"  aria-label="{{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }} dashboard">
                <x-brand-logo variant="mark" />
            </a>
        </div>

        <a id="mobile_btn" class="mobile_btn" href="#sidebar" aria-label="Open Navigation Menu" aria-controls="sidebar" aria-expanded="false">
            <span class="bar-icon" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <nav class="topbar-context" aria-label="Breadcrumb">
            <button type="button" id="sidebar-toggle" class="btn btn-outline-secondary btn-sm erp-sidebar-toggle" aria-controls="sidebar" aria-expanded="true" aria-label="Collapse Navigation Menu"><i class="ti ti-menu-2" aria-hidden="true"></i></button>
            <a class="topbar-context-label" href="{{ route($homeRoute) }}">Workspace</a>
            <i class="ti ti-chevron-right" aria-hidden="true"></i>
            <strong aria-current="page">@yield('page-title', 'Dashboard')</strong>
        </nav>

        <button type="button" class="erp-menu-search-trigger" data-bs-toggle="modal" data-bs-target="#menu-search-modal" aria-label="Search Menus" aria-haspopup="dialog">
            <i class="ti ti-search" aria-hidden="true"></i>
            <span>Search Menus</span>
        </button>

        @impersonating()
            <a href="{{ route('impersonate.leave') }}" class="btn btn-warning btn-sm ms-2 text-nowrap" title="Return to Parent" aria-label="Return to Parent"><i class="ti ti-logout me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Return to Parent</span></a>
        @endImpersonating

        <ul class="nav user-menu">
            @if ($canMarkAttendance)
                <li class="nav-item dropdown"><a href="#" class="nav-link" data-bs-toggle="dropdown" aria-expanded="false">Attendance</a><div class="dropdown-menu dropdown-menu-end"><form method="POST" action="{{ route('attendance.self') }}">@csrf<button class="dropdown-item" name="action" value="in">Check In</button><button class="dropdown-item" name="action" value="out">Check Out</button></form></div></li>
            @endif
            <li class="nav-item">
                @include('partials.theme-toggle')
            </li>
            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen" class="win-maximize" title="Toggle Full Screen" aria-label="Toggle Full Screen">
                    <i class="ti ti-maximize" aria-hidden="true"></i>
                </a>
            </li>
            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset topbar-profile" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open Account Menu">
                    <span class="user-info p-0">
                        <span class="user-letter">
                            <img src="{{ $avatarUrl }}" alt="" class="img-fluid">
                        </span>
                    </span>
                    <span class="erp-account-name text-truncate">{{ $currentUser->name }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end menu-drop-user">
                    <div class="profileset d-flex align-items-center">
                        <span class="user-img me-2">
                            <img src="{{ $avatarUrl }}" alt="" class="rounded-circle">
                        </span>
                        <div class="min-w-0">
                            <h6 class="fw-semibold text-truncate mb-1">{{ $currentUser->name }}</h6>
                            <p class="text-truncate mb-0">{{ $currentUser->email }}</p>
                        </div>
                    </div>
                        <a class="dropdown-item" href="{{ route('my-account.show') }}">
                            <i class="ti ti-user-circle me-2" aria-hidden="true"></i>My Account
                        </a>
                    <a class="dropdown-item" href="{{ route($homeRoute) }}">
                        <i class="ti ti-layout-dashboard me-2" aria-hidden="true"></i>Dashboard
                    </a>
                    <hr class="my-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item logout">
                            <i class="ti ti-logout me-2" aria-hidden="true"></i>Sign Out
                        </button>
                    </form>
                </div>
            </li>
        </ul>

        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open Account Menu">
                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
                @if ($canMarkAttendance)
                    <form method="POST" action="{{ route('attendance.self') }}">@csrf<button class="dropdown-item" name="action" value="in">Check In</button><button class="dropdown-item" name="action" value="out">Check Out</button></form>
                @endif
                <button type="button" class="dropdown-item" data-theme-toggle><span class="theme-label-light">Dark Mode</span><span class="theme-label-dark">Light Mode</span></button>
                <a class="dropdown-item" href="{{ route('my-account.show') }}">My Account</a>
                <a class="dropdown-item" href="{{ route($homeRoute) }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Sign Out</button>
                </form>
            </div>
        </div>
    </div>
</header>
