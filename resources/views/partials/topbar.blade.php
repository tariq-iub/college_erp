@php
    $currentUser = auth()->user();
    $canViewProfile = $currentUser
        && Route::has('admin.users.show')
        && $currentUser->canAccessRoute('admin.users.show');
    $canMarkAttendance = $currentUser && Route::has('attendance.self')
        && \Illuminate\Support\Facades\Schema::hasColumn('employees', 'user_id')
        && \Modules\FacultyHR\Models\Employee::where('user_id', $currentUser->id)->where('status', 'active')->exists();
@endphp

<header class="header" aria-label="Application Header">
    <div class="main-header">
        <div class="header-left active">
            <a href="{{ route('dashboard') }}" class="logo logo-normal erp-brand" aria-label="{{ config('app.name') }} dashboard">
                <img src="{{ asset('assets/img/logo.png') }}" alt="">
                <span>{{ config('app.name') }}</span>
            </a>
            <a href="{{ route('dashboard') }}" class="logo-small erp-brand-small" aria-label="{{ config('app.name') }} dashboard">
                <img src="{{ asset('assets/img/logo.png') }}" alt="">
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
            <a class="topbar-context-label" href="{{ route('dashboard') }}">Workspace</a>
            <i class="ti ti-chevron-right" aria-hidden="true"></i>
            <strong aria-current="page">@yield('page-title', 'Dashboard')</strong>
        </nav>

        <button type="button" class="erp-menu-search-trigger" data-bs-toggle="modal" data-bs-target="#menu-search-modal" aria-label="Search Menus" aria-haspopup="dialog">
            <i class="ti ti-search" aria-hidden="true"></i>
            <span>Search Menus</span>
        </button>

        <ul class="nav user-menu">
            @if ($canMarkAttendance)
                <li class="nav-item dropdown"><a href="#" class="nav-link" data-bs-toggle="dropdown" aria-expanded="false">Attendance</a><div class="dropdown-menu dropdown-menu-end"><form method="POST" action="{{ route('attendance.self') }}">@csrf<button class="dropdown-item" name="action" value="in">Check In</button><button class="dropdown-item" name="action" value="out">Check Out</button></form></div></li>
            @endif
            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen" class="win-maximize" title="Toggle Full Screen" aria-label="Toggle Full Screen">
                    <i class="ti ti-maximize" aria-hidden="true"></i>
                </a>
            </li>
            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset topbar-profile" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open Account Menu">
                    <span class="user-info p-0">
                        <span class="user-letter">
                            <img src="{{ asset('assets/img/user.jpg') }}" alt="" class="img-fluid">
                        </span>
                    </span>
                    <span class="erp-account-name text-truncate">{{ $currentUser->name }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end menu-drop-user">
                    <div class="profileset d-flex align-items-center">
                        <span class="user-img me-2">
                            <img src="{{ asset('assets/img/user.jpg') }}" alt="" class="rounded-circle">
                        </span>
                        <div class="min-w-0">
                            <h6 class="fw-semibold text-truncate mb-1">{{ $currentUser->name }}</h6>
                            <p class="text-truncate mb-0">{{ $currentUser->email }}</p>
                        </div>
                    </div>
                    @if ($canViewProfile)
                        <a class="dropdown-item" href="{{ route('admin.users.show', $currentUser) }}">
                            <i class="ti ti-user-circle me-2" aria-hidden="true"></i>My Account
                        </a>
                    @endif
                    <a class="dropdown-item" href="{{ route('dashboard') }}">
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
                @if ($canViewProfile)
                    <a class="dropdown-item" href="{{ route('admin.users.show', $currentUser) }}">My Account</a>
                @endif
                <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Sign Out</button>
                </form>
            </div>
        </div>
    </div>
</header>
