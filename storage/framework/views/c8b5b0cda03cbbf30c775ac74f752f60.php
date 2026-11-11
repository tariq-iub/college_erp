<?php $__env->startSection('title', 'Activity Details'); ?>
<?php $__env->startSection('page-title', 'Activity Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Activity Details','subtitle' => 'Inspect the complete audit record and captured request context.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Activity Details','subtitle' => 'Inspect the complete audit record and captured request context.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Activity log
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
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h2 class="fs-18 mb-0"><?php echo e($activity->description); ?></h2>
                            <span class="role-chip"><?php echo e($activity->event ?: 'event'); ?></span>
                        </div>
                        <span class="text-secondary small">Activity #<?php echo e($activity->id); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->log_name): ?>
                        <span class="meta-chip"><?php echo e($activity->log_name); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="card-body">
                    <dl class="detail-meta mb-4">
                        <div class="detail-meta-item">
                            <dt>Date and time</dt>
                            <dd><?php echo e($activity->created_at?->format('d M Y, H:i:s') ?? '—'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Relative time</dt>
                            <dd><?php echo e($activity->created_at?->diffForHumans() ?? '—'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Subject</dt>
                            <dd><?php echo e($activity->subject_type ? class_basename($activity->subject_type).' #'.$activity->subject_id : 'No model subject'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Action by</dt>
                            <dd><?php echo e($activity->causer?->name ?? 'System'); ?></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>IP address</dt>
                            <dd><code><?php echo e(data_get($activity->properties, 'request.ip') ?: 'Not captured'); ?></code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Batch UUID</dt>
                            <dd><code><?php echo e($activity->batch_uuid ?: 'None'); ?></code></dd>
                        </div>
                    </dl>

                    <h3 class="fs-16 mb-3">Recorded properties</h3>
                    <pre class="json-viewer"><?php echo e(json_encode($activity->properties ?? (object) [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?></pre>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="fs-17 mb-0">Actor</h2>
                </div>
                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activity->causer instanceof \App\Models\User): ?>
                        <div class="table-user">
                            <img src="<?php echo e(asset('assets/img/user.jpg')); ?>" class="table-avatar" alt="">
                            <div class="min-w-0">
                                <a href="<?php echo e(route('admin.users.show', $activity->causer)); ?>" class="fw-semibold d-block text-truncate"><?php echo e($activity->causer->name); ?></a>
                                <span class="text-secondary small d-block text-truncate"><?php echo e($activity->causer->email); ?></span>
                            </div>
                        </div>
                    <?php elseif($activity->causer): ?>
                        <div class="detail-meta-item">
                            <dt>Causer model</dt>
                            <dd><?php echo e(class_basename($activity->causer_type)); ?> #<?php echo e($activity->causer_id); ?></dd>
                        </div>
                    <?php else: ?>
                        <div class="empty-state py-4">
                            <i class="ti ti-settings-automation" aria-hidden="true"></i>
                            This action was generated by the system.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="fs-17 mb-0">Request context</h2>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt class="text-secondary small text-uppercase mb-1">Method</dt>
                        <dd class="mb-3"><code><?php echo e(data_get($activity->properties, 'request.method') ?: 'Not captured'); ?></code></dd>
                        <dt class="text-secondary small text-uppercase mb-1">URL</dt>
                        <dd class="mb-3 text-break"><code><?php echo e(data_get($activity->properties, 'request.url') ?: 'Not captured'); ?></code></dd>
                        <dt class="text-secondary small text-uppercase mb-1">User agent</dt>
                        <dd class="mb-0 text-break"><?php echo e(data_get($activity->properties, 'request.user_agent') ?: 'Not captured'); ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views/admin/activity/show.blade.php ENDPATH**/ ?>