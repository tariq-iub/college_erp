<?php $__env->startSection('title', $menu->name); ?>
<?php $__env->startSection('page-title', 'Menu Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Menu Details','subtitle' => 'Review this navigation resource and its route authorization settings.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Menu Details','subtitle' => 'Review this navigation resource and its route authorization settings.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.menus.index')); ?>" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Menus
            </a>
            <a href="<?php echo e(route('admin.menus.edit', $menu)); ?>" class="btn btn-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit menu
            </a>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>

    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="detail-hero mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="resource-tree-icon" style="width: 52px; height: 52px;">
                                <i class="bi <?php echo e($menu->icon ?: 'bi-circle'); ?> fs-22" aria-hidden="true"></i>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="fs-22 mb-0"><?php echo e($menu->name); ?></h2>
                                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $menu->is_active, 'status-inactive' => ! $menu->is_active]); ?>">
                                        <?php echo e($menu->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($menu->is_visible)): ?>
                                        <span class="meta-chip">Hidden</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <code><?php echo e($menu->slug); ?></code>
                            </div>
                        </div>
                    </div>

                    <dl class="detail-meta mb-0">
                        <div class="detail-meta-item">
                            <dt>Route name</dt>
                            <dd><code><?php echo e($menu->route_name ?: 'Visual group only'); ?></code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Route pattern</dt>
                            <dd><code><?php echo e($menu->route_pattern ?: ($menu->route_name ?: 'None')); ?></code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Parent menu</dt>
                            <dd><?php echo e($menu->parent?->name ?? 'Top level'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Sort order</dt>
                            <dd><?php echo e($menu->sort_order); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Icon class</dt>
                            <dd><code><?php echo e($menu->icon ?: 'bi-circle'); ?></code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Created</dt>
                            <dd><?php echo e($menu->created_at?->format('d M Y, H:i') ?? '—'); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="fs-17 mb-1">Authorized roles</h2>
                    <p class="text-secondary small mb-0">Roles currently assigned to this resource.</p>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $menu->roles->sortBy('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e(route('admin.roles.show', $role)); ?>" class="role-chip"><?php echo e($role->name); ?></a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="empty-state w-100 py-4">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                No roles are assigned.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-danger mt-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="fs-16 text-danger mb-1">Delete menu</h2>
                <p class="text-secondary mb-0">Menus with child items must be reorganized before they can be deleted.</p>
            </div>
            <form method="POST" action="<?php echo e(route('admin.menus.destroy', $menu)); ?>" onsubmit="return confirm('Delete this menu resource?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">
                    <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete menu
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\admin\menus\show.blade.php ENDPATH**/ ?>