<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Administration Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Administration Dashboard','subtitle' => 'A current overview of accounts, authorization resources, and security activity.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Administration Dashboard','subtitle' => 'A current overview of accounts, authorization resources, and security activity.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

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

    <?php
        $activeShare = $stats['users'] > 0 ? min(100, (int) round($stats['active_users'] / $stats['users'] * 100)) : 0;
    ?>

    <section class="dashboard-hero" aria-labelledby="account-overview">
        <div>
            <h2 id="account-overview">Account Access</h2>
            <p>Review who can sign in and monitor recent access activity.</p>
        </div>
        <div class="dashboard-coverage">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stats['users'] > 0): ?>
                <div class="d-flex justify-content-between gap-2 mb-2">
                    <span>Active Accounts</span>
                    <strong><?php echo e($activeShare); ?>%</strong>
                </div>
                <div class="progress" role="progressbar" aria-label="Share of registered accounts active" aria-valuenow="<?php echo e($activeShare); ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: <?php echo e($activeShare); ?>%"></div>
                </div>
                <p class="small mt-2"><?php echo e(number_format($stats['active_users'])); ?> of <?php echo e(number_format($stats['users'])); ?> registered accounts</p>
            <?php else: ?>
                <p>No registered accounts to summarize.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <dl class="dashboard-metrics">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['Users', $stats['users'], 'ti-users', 'blue'],
            ['Active users', $stats['active_users'], 'ti-user-check', 'mint'],
            ['Roles', $stats['roles'], 'ti-user-shield', 'violet'],
            ['Menus', $stats['menus'], 'ti-menu-2', 'cyan'],
            ['Denied requests · 24h', $stats['unauthorized'], 'ti-shield-exclamation', 'coral'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $tone]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="dashboard-metric dashboard-metric--<?php echo e($tone); ?>">
                <dt class="dashboard-metric-label">
                    <span class="dashboard-metric-icon" aria-hidden="true"><i class="ti <?php echo e($icon); ?>"></i></span>
                    <span class="d-block mt-2"><?php echo e($label); ?></span>
                </dt>
                <dd class="dashboard-metric-value mb-0"><?php echo e(number_format($value)); ?></dd>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </dl>

    <?php if (isset($component)) { $__componentOriginal58a1d3adf3cc407e1116f306d0841ac4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58a1d3adf3cc407e1116f306d0841ac4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.directory-table','data' => ['title' => 'Recent Activity','description' => 'The latest audited changes across the platform.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('directory-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Recent Activity','description' => 'The latest audited changes across the platform.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('tools', null, []); ?> 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->canAccessRoute('admin.activity-logs.index')): ?>
                <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="btn btn-sm btn-outline-primary">View All Activity</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php $__env->endSlot(); ?>
        <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Event</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action By</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td>
                                <span class="d-block text-nowrap"><?php echo e($activity->created_at?->format('d M Y, H:i')); ?></span>
                                <span class="text-secondary small"><?php echo e($activity->created_at?->diffForHumans()); ?></span>
                            </td>
                            <td><span class="role-chip"><?php echo e($activity->event ?: 'event'); ?></span></td>
                            <td><?php echo e($activity->description); ?></td>
                            <td><?php echo e($activity->causer?->name ?? 'System'); ?></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalb815d8f7f9f7f843bec97f65a11b67e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb815d8f7f9f7f843bec97f65a11b67e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.directory-empty','data' => ['columns' => '4','title' => 'No Activity Found','icon' => 'ti-activity-heartbeat']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('directory-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['columns' => '4','title' => 'No Activity Found','icon' => 'ti-activity-heartbeat']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
No activity has been recorded yet. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb815d8f7f9f7f843bec97f65a11b67e3)): ?>
<?php $attributes = $__attributesOriginalb815d8f7f9f7f843bec97f65a11b67e3; ?>
<?php unset($__attributesOriginalb815d8f7f9f7f843bec97f65a11b67e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb815d8f7f9f7f843bec97f65a11b67e3)): ?>
<?php $component = $__componentOriginalb815d8f7f9f7f843bec97f65a11b67e3; ?>
<?php unset($__componentOriginalb815d8f7f9f7f843bec97f65a11b67e3); ?>
<?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58a1d3adf3cc407e1116f306d0841ac4)): ?>
<?php $attributes = $__attributesOriginal58a1d3adf3cc407e1116f306d0841ac4; ?>
<?php unset($__attributesOriginal58a1d3adf3cc407e1116f306d0841ac4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58a1d3adf3cc407e1116f306d0841ac4)): ?>
<?php $component = $__componentOriginal58a1d3adf3cc407e1116f306d0841ac4; ?>
<?php unset($__componentOriginal58a1d3adf3cc407e1116f306d0841ac4); ?>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views/dashboard.blade.php ENDPATH**/ ?>