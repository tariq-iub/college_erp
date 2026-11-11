<?php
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
?>

<aside class="sidebar" id="sidebar" aria-label="Primary navigation">
    <div class="sidebar-logo">
        <button type="button" class="erp-drawer-close" aria-label="Close navigation">
            <i class="ti ti-x" aria-hidden="true"></i>
        </button>
        <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-normal erp-brand" aria-label="<?php echo e(config('app.name')); ?> dashboard">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            <span><?php echo e(config('app.name')); ?></span>
        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="logo-small erp-brand-small" aria-label="<?php echo e(config('app.name')); ?> dashboard">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
        </a>
        <a id="toggle_btn" href="javascript:void(0);" class="active" aria-label="Collapse navigation menu">
            <i data-feather="chevrons-right" class="feather-16" aria-hidden="true"></i>
        </a>
    </div>

    <div class="sidebar-inner">
        <nav id="sidebar-menu" class="sidebar-menu" aria-label="Authorized menu">
            <ul>
                <li class="submenu-open">
                    <h2 class="submenu-hdr">Navigation</h2>
                    <ul>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php echo $__env->make('partials.sidebar-item', [
                                'item' => $item,
                                'level' => 0,
                                'menuIsActive' => $menuIsActive,
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <li class="sidebar-empty">
                                <i class="ti ti-lock" aria-hidden="true"></i>
                                <span>No menu access assigned</span>
                            </li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<?php /**PATH D:\Projects\www\college_erp\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>