<?php
    $assigned = $role->menus->contains('id', $item['id']);
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
?>

<label class="menu-check-row d-block" style="--tree-depth: <?php echo e(min($depth, 5)); ?>;" for="menu-<?php echo e($item['id']); ?>">
    <span class="form-check d-flex align-items-start gap-3 mb-0">
        <input id="menu-<?php echo e($item['id']); ?>"
               class="form-check-input ms-0 flex-shrink-0"
               type="checkbox"
               name="menus[]"
               value="<?php echo e($item['id']); ?>"
               <?php if($assigned): echo 'checked'; endif; ?>>
        <span class="form-check-label flex-grow-1 min-w-0">
            <span class="d-flex flex-wrap align-items-center gap-2">
                <strong class="text-gray-9">
                    <i class="bi <?php echo e($item['icon'] ?: 'bi-circle'); ?> me-1" aria-hidden="true"></i><?php echo e($item['name']); ?>

                </strong>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $item['is_active']): ?>
                    <span class="status-badge status-inactive">Inactive</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $item['is_visible']): ?>
                    <span class="meta-chip">Hidden</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </span>
            <small class="text-secondary d-block mt-1">
                <?php echo e($pattern ?: 'Visual navigation group'); ?>

            </small>
        </span>
    </span>
</label>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['children'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php echo $__env->make('admin.roles.menu-check', [
        'item' => $child,
        'role' => $role,
        'depth' => $depth + 1,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\resources\views\admin\roles\menu-check.blade.php ENDPATH**/ ?>