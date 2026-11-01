<?php $__env->startSection('title', 'Roles'); ?>
<?php $__env->startSection('page-title', 'Roles'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Roles','subtitle' => 'Manage role definitions and their menu authorization coverage.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Roles','subtitle' => 'Manage role definitions and their menu authorization coverage.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-primary">
                <i class="ti ti-shield-plus me-2" aria-hidden="true"></i>Create role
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

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2 class="fs-17 mb-1">Role directory</h2>
                <p class="text-secondary small mb-0">Roles combine users with authorized navigation resources.</p>
            </div>
            <span class="meta-chip"><?php echo e(number_format($roles->total())); ?> <?php echo e(Str::plural('role', $roles->total())); ?></span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Users</th>
                        <th scope="col" class="text-center">Menus</th>
                        <th scope="col">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('admin.roles.show', $role)); ?>" class="fw-semibold text-gray-9 d-block"><?php echo e($role->name); ?></a>
                                <code><?php echo e($role->slug); ?></code>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role->description): ?>
                                    <div class="text-secondary small mt-1 text-truncate" style="max-width: 360px;"><?php echo e($role->description); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active]); ?>">
                                    <i class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ti', 'ti-circle-check' => $role->is_active, 'ti-circle-x' => ! $role->is_active]); ?>" aria-hidden="true"></i>
                                    <?php echo e($role->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                            </td>
                            <td class="text-center"><span class="meta-chip"><?php echo e($role->users_count); ?></span></td>
                            <td class="text-center"><span class="meta-chip"><?php echo e($role->menus_count); ?></span></td>
                            <td>
                                <span class="d-block"><?php echo e($role->created_at?->format('d M Y') ?? '—'); ?></span>
                                <span class="text-secondary small"><?php echo e($role->created_at?->diffForHumans()); ?></span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="<?php echo e(route('admin.roles.show', $role)); ?>" class="action-btn" title="View role" aria-label="View <?php echo e($role->name); ?>">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.roles.menus.edit', $role)); ?>" class="action-btn" title="Assign menus" aria-label="Assign menus to <?php echo e($role->name); ?>">
                                        <i class="ti ti-lock-access" aria-hidden="true"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.roles.edit', $role)); ?>" class="action-btn" title="Edit role" aria-label="Edit <?php echo e($role->name); ?>">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role->slug !== config('rbac.super_admin_slug')): ?>
                                        <form method="POST" action="<?php echo e(route('admin.roles.destroy', $role)); ?>" onsubmit="return confirm('Delete this role?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="action-btn action-danger" title="Delete role" aria-label="Delete <?php echo e($role->name); ?>">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No roles found</strong>
                                Create a role to start assigning access.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($roles->hasPages()): ?>
            <div class="card-footer d-flex flex-wrap align-items-center gap-3">
                <span class="text-secondary small">
                    Showing <?php echo e($roles->firstItem() ?? 0); ?>–<?php echo e($roles->lastItem() ?? 0); ?> of <?php echo e($roles->total()); ?>

                </span>
                <div class="ms-auto"><?php echo e($roles->onEachSide(1)->links()); ?></div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\admin\roles\index.blade.php ENDPATH**/ ?>