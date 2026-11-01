<?php $__env->startSection('title', $role->name); ?>
<?php $__env->startSection('page-title', 'Role Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Role Details','subtitle' => 'Review membership and the navigation resources authorized by this role.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Role Details','subtitle' => 'Review membership and the navigation resources authorized by this role.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Roles
            </a>
            <a href="<?php echo e(route('admin.roles.edit', $role)); ?>" class="btn btn-outline-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit
            </a>
            <a href="<?php echo e(route('admin.roles.menus.edit', $role)); ?>" class="btn btn-primary">
                <i class="ti ti-lock-access me-2" aria-hidden="true"></i>Assign menus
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

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="detail-hero">
                <div class="d-flex align-items-start gap-3">
                    <span class="resource-tree-icon" style="width: 52px; height: 52px;">
                        <i class="ti ti-user-shield fs-24" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h2 class="fs-22 mb-0"><?php echo e($role->name); ?></h2>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active]); ?>">
                                <?php echo e($role->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </div>
                        <code><?php echo e($role->slug); ?></code>
                        <p class="text-secondary mt-3 mb-0"><?php echo e($role->description ?: 'No description provided for this role.'); ?></p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="meta-chip"><i class="ti ti-users" aria-hidden="true"></i><?php echo e($role->users->count()); ?> users</span>
                    <span class="meta-chip"><i class="ti ti-menu-2" aria-hidden="true"></i><?php echo e($role->menus->count()); ?> menus</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="fs-17 mb-1">Assigned users</h2>
                    <p class="text-secondary small mb-0">Users currently carrying this role.</p>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $role->users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                                <img src="<?php echo e(asset('assets/img/user.jpg')); ?>" class="table-avatar" alt="">
                                <span class="min-w-0">
                                    <strong class="d-block text-truncate"><?php echo e($user->name); ?></strong>
                                    <small class="text-secondary d-block text-truncate"><?php echo e($user->email); ?></small>
                                </span>
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $user->is_active, 'status-inactive' => ! $user->is_active, 'ms-auto']); ?>">
                                    <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="empty-state">
                                <i class="ti ti-user-off" aria-hidden="true"></i>
                                No users are assigned to this role.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h2 class="fs-17 mb-1">Authorized menus</h2>
                        <p class="text-secondary small mb-0">Menu records also protect their matching backend routes.</p>
                    </div>
                    <a href="<?php echo e(route('admin.roles.menus.edit', $role)); ?>" class="btn btn-sm btn-outline-primary">Manage</a>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $role->menus->sortBy('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <span class="role-chip">
                                <i class="bi <?php echo e($menu->icon ?: 'bi-circle'); ?>" aria-hidden="true"></i><?php echo e($menu->name); ?>

                            </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="empty-state w-100">
                                <i class="ti ti-menu-off" aria-hidden="true"></i>
                                No menu resources are assigned to this role.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role->slug !== config('rbac.super_admin_slug')): ?>
        <div class="card border-danger mt-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h2 class="fs-16 text-danger mb-1">Delete role</h2>
                    <p class="text-secondary mb-0">Deleting this role removes its user and menu associations.</p>
                </div>
                <form method="POST" action="<?php echo e(route('admin.roles.destroy', $role)); ?>" onsubmit="return confirm('Delete this role?');">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete role
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\admin\roles\show.blade.php ENDPATH**/ ?>