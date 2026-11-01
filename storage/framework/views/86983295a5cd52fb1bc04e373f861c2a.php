<?php
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
?>

<div class="resource-tree-row" style="--tree-depth: <?php echo e(min($depth, 5)); ?>;">
    <div class="resource-tree-main">
        <span class="resource-tree-icon">
            <i class="bi <?php echo e($item['icon'] ?: 'bi-circle'); ?>" aria-hidden="true"></i>
        </span>
        <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <strong class="text-gray-9"><?php echo e($item['name']); ?></strong>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($item['is_active'])): ?>
                    <span class="status-badge status-inactive">Inactive</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($item['is_visible'])): ?>
                    <span class="meta-chip">Hidden</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <code><?php echo e($pattern ?: 'Visual group'); ?></code>
                <span class="text-secondary small">Order <?php echo e($item['sort_order']); ?></span>
            </div>
        </div>
    </div>

    <div class="action-group">
        <a href="<?php echo e(route('admin.menus.show', $item['id'])); ?>" class="action-btn" title="View menu" aria-label="View <?php echo e($item['name']); ?>">
            <i class="ti ti-eye" aria-hidden="true"></i>
        </a>
        <a href="<?php echo e(route('admin.menus.edit', $item['id'])); ?>" class="action-btn" title="Edit menu" aria-label="Edit <?php echo e($item['name']); ?>">
            <i class="ti ti-edit" aria-hidden="true"></i>
        </a>
    </div>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['children'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php echo $__env->make('admin.menus.tree-row', ['item' => $child, 'depth' => $depth + 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\resources\views\admin\menus\tree-row.blade.php ENDPATH**/ ?>