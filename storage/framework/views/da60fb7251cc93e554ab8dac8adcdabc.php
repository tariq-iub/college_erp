<?php
    $children = collect($item['children'] ?? []);
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
    $active = $menuIsActive($item);
    $routeName = $item['route_name'] ?? null;
    $hasRoute = $routeName && Route::has($routeName);
    $icon = $item['icon'] ?: 'bi-circle';
    $itemId = 'sidebar-menu-'.$item['id'];
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($children->isNotEmpty()): ?>
    <li class="<?php echo \Illuminate\Support\Arr::toCssClasses(['submenu', 'submenu-two' => $level > 0, 'active' => $active]); ?>">
        <a href="javascript:void(0);"
           class="<?php echo \Illuminate\Support\Arr::toCssClasses(['subdrop' => $active, 'active' => $active]); ?>"
           aria-expanded="<?php echo e($active ? 'true' : 'false'); ?>"
           aria-controls="<?php echo e($itemId); ?>">
            <i class="bi <?php echo e($icon); ?> fs-16 me-2" aria-hidden="true"></i>
            <span><?php echo e($item['name']); ?></span>
            <span class="menu-arrow" aria-hidden="true"></span>
        </a>
        <ul id="<?php echo e($itemId); ?>" style="<?php echo \Illuminate\Support\Arr::toCssStyles(['display: block' => $active]) ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php echo $__env->make('partials.sidebar-item', [
                    'item' => $child,
                    'level' => $level + 1,
                    'menuIsActive' => $menuIsActive,
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>
    </li>
<?php elseif($hasRoute): ?>
    <li class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => $active]); ?>">
        <a href="<?php echo e(route($routeName, $item['route_parameters'] ?? [])); ?>"
           class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => $active]); ?>"
           <?php if($active): ?> aria-current="page" <?php endif; ?>>
            <i class="bi <?php echo e($icon); ?> fs-16 me-2" aria-hidden="true"></i>
            <span><?php echo e($item['name']); ?></span>
        </a>
    </li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\resources\views/partials/sidebar-item.blade.php ENDPATH**/ ?>