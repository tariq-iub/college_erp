<?php
    $currentUser = auth()->user();
    $canViewProfile = $currentUser
        && Route::has('admin.users.show')
        && $currentUser->canAccessRoute('admin.users.show');
?>

<header class="header" aria-label="Application header">
    <div class="main-header">
        <div class="header-left active">
            <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-normal erp-brand" aria-label="<?php echo e(config('app.name')); ?> dashboard">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
                <span><?php echo e(config('app.name')); ?></span>
            </a>
            <a href="<?php echo e(route('dashboard')); ?>" class="logo-small erp-brand-small" aria-label="<?php echo e(config('app.name')); ?> dashboard">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            </a>
        </div>

        <a id="mobile_btn" class="mobile_btn" href="#sidebar" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false">
            <span class="bar-icon" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <nav class="topbar-context" aria-label="Breadcrumb">
            <a class="topbar-context-label" href="<?php echo e(route('dashboard')); ?>">Workspace</a>
            <i class="ti ti-chevron-right" aria-hidden="true"></i>
            <strong aria-current="page"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></strong>
        </nav>

        <button type="button" class="erp-menu-search-trigger" data-bs-toggle="modal" data-bs-target="#menu-search-modal" aria-label="Search menus" aria-haspopup="dialog">
            <i class="ti ti-search" aria-hidden="true"></i>
            <span>Search menus</span>
        </button>

        <ul class="nav user-menu">
            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen" class="win-maximize" title="Toggle full screen" aria-label="Toggle full screen">
                    <i class="ti ti-maximize" aria-hidden="true"></i>
                </a>
            </li>
            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset topbar-profile" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open account menu">
                    <span class="user-info p-0">
                        <span class="user-letter">
                            <img src="<?php echo e(asset('assets/img/user.jpg')); ?>" alt="" class="img-fluid">
                        </span>
                    </span>
                    <span class="erp-account-name text-truncate"><?php echo e($currentUser->name); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end menu-drop-user">
                    <div class="profileset d-flex align-items-center">
                        <span class="user-img me-2">
                            <img src="<?php echo e(asset('assets/img/user.jpg')); ?>" alt="" class="rounded-circle">
                        </span>
                        <div class="min-w-0">
                            <h6 class="fw-semibold text-truncate mb-1"><?php echo e($currentUser->name); ?></h6>
                            <p class="text-truncate mb-0"><?php echo e($currentUser->email); ?></p>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canViewProfile): ?>
                        <a class="dropdown-item" href="<?php echo e(route('admin.users.show', $currentUser)); ?>">
                            <i class="ti ti-user-circle me-2" aria-hidden="true"></i>My account
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">
                        <i class="ti ti-layout-dashboard me-2" aria-hidden="true"></i>Dashboard
                    </a>
                    <hr class="my-2">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item logout">
                            <i class="ti ti-logout me-2" aria-hidden="true"></i>Sign out
                        </button>
                    </form>
                </div>
            </li>
        </ul>

        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open account menu">
                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canViewProfile): ?>
                    <a class="dropdown-item" href="<?php echo e(route('admin.users.show', $currentUser)); ?>">My account</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="dropdown-item text-danger">Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>
<?php /**PATH D:\Projects\www\college_erp\resources\views/partials/topbar.blade.php ENDPATH**/ ?>