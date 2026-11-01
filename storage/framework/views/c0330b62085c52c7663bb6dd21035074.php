<?php $__env->startSection('title', $user->name); ?>
<?php $__env->startSection('page-title', 'User Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'User Profile','subtitle' => 'Review account status, identity, and access assignments.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'User Profile','subtitle' => 'Review account status, identity, and access assignments.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Users
            </a>
            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-outline-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit
            </a>
            <a href="<?php echo e(route('admin.users.roles.edit', $user)); ?>" class="btn btn-primary">
                <i class="ti ti-shield-cog me-2" aria-hidden="true"></i>Manage roles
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
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <img src="<?php echo e(asset('assets/img/user.jpg')); ?>" class="profile-avatar mb-3" alt="">
                    <h2 class="fs-21 mb-1"><?php echo e($user->name); ?></h2>
                    <p class="text-secondary mb-3 text-break"><?php echo e($user->email); ?></p>
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $user->is_active, 'status-inactive' => ! $user->is_active]); ?>">
                        <i class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ti', 'ti-circle-check' => $user->is_active, 'ti-circle-x' => ! $user->is_active]); ?>" aria-hidden="true"></i>
                        <?php echo e($user->is_active ? 'Active account' : 'Inactive account'); ?>

                    </span>

                    <hr class="my-4">

                    <div class="d-grid gap-2 text-start">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->canAccessRoute('admin.activity-logs.index')): ?>
                        <a href="<?php echo e(route('admin.activity-logs.index', ['user_id' => $user->id])); ?>" class="btn btn-outline-secondary">
                            <i class="ti ti-activity me-2" aria-hidden="true"></i>View user activity
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="<?php echo e(route('admin.users.roles.edit', $user)); ?>" class="btn btn-outline-secondary">
                            <i class="ti ti-user-shield me-2" aria-hidden="true"></i>Update role access
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="fs-17 mb-0">Account information</h2>
                </div>
                <div class="card-body">
                    <dl class="detail-meta mb-0">
                        <div class="detail-meta-item">
                            <dt>Email</dt>
                            <dd><?php echo e($user->email); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Email verification</dt>
                            <dd><?php echo e($user->email_verified_at ? $user->email_verified_at->format('d M Y, H:i') : 'Not verified'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Created</dt>
                            <dd><?php echo e($user->created_at?->format('d M Y, H:i') ?? '—'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Last updated</dt>
                            <dd><?php echo e($user->updated_at?->format('d M Y, H:i') ?? '—'); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h2 class="fs-17 mb-1">Assigned roles</h2>
                        <p class="text-secondary small mb-0">Effective navigation access is calculated from active roles.</p>
                    </div>
                    <span class="meta-chip"><?php echo e($user->roles->count()); ?> <?php echo e(Str::plural('role', $user->roles->count())); ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="col-md-6">
                                <div class="detail-meta-item h-100">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <h3 class="fs-15 mb-1"><?php echo e($role->name); ?></h3>
                                            <code><?php echo e($role->slug); ?></code>
                                        </div>
                                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active]); ?>">
                                            <?php echo e($role->is_active ? 'Active' : 'Inactive'); ?>

                                        </span>
                                    </div>
                                    <p class="text-secondary small mt-3 mb-0"><?php echo e($role->description ?: 'No role description provided.'); ?></p>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="col-12 empty-state">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No roles assigned</strong>
                                This user currently has no role-based menu access.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->id() !== $user->id): ?>
        <div class="card border-danger mt-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h2 class="fs-16 text-danger mb-1">Delete account</h2>
                    <p class="text-secondary mb-0">This removes the account and revokes its access.</p>
                </div>
                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" onsubmit="return confirm('Delete this user account?');">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete user
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\admin\users\show.blade.php ENDPATH**/ ?>