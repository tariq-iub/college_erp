<?php $__env->startSection('title', 'User Activities'); ?>
<?php $__env->startSection('page-title', 'User Activities'); ?>

<?php $__env->startSection('content'); ?>
<div class="content">
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'User Activities','subtitle' => 'Monitor account actions, security events, and audited model changes.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'User Activities','subtitle' => 'Monitor account actions, security events, and audited model changes.']); ?>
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

    <div class="card filter-card mb-4">
        <div class="card-header">
            <h2 class="fs-17 mb-1">Filter activity</h2>
            <p class="text-secondary small mb-0">Narrow the audit trail by user, event, model, date, or IP address.</p>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.activity-logs.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-3">
                    <label for="user_id" class="form-label">User</label>
                    <select id="user_id" name="user_id" class="form-select">
                        <option value="">All users</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($user->id); ?>" <?php if((string) request('user_id') === (string) $user->id): echo 'selected'; endif; ?>>
                                <?php echo e($user->name); ?> — <?php echo e($user->email); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="event" class="form-label">Event</label>
                    <input id="event" name="event" type="text" class="form-control" value="<?php echo e(request('event')); ?>" placeholder="user_updated">
                </div>

                <div class="col-md-6 col-xl-3">
                    <label for="subject_type" class="form-label">Model class</label>
                    <input id="subject_type" name="subject_type" type="text" class="form-control" value="<?php echo e(request('subject_type')); ?>" placeholder="App\Models\User">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="ip" class="form-label">IP address</label>
                    <input id="ip" name="ip" type="text" class="form-control" value="<?php echo e(request('ip')); ?>" placeholder="192.0.2.10">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="date_from" class="form-label">From</label>
                    <input id="date_from" name="date_from" type="date" class="form-control" value="<?php echo e(request('date_from')); ?>">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="date_to" class="form-label">To</label>
                    <input id="date_to" name="date_to" type="date" class="form-control" value="<?php echo e(request('date_to')); ?>">
                </div>

                <div class="col-12 col-xl-4 ms-xl-auto d-flex flex-wrap justify-content-xl-end gap-2 filter-actions">
                    <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="btn btn-outline-secondary">Clear filters</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-filter me-2" aria-hidden="true"></i>Apply filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2 class="fs-17 mb-1">Audit trail</h2>
                <p class="text-secondary small mb-0">Newest activities are shown first.</p>
            </div>
            <span class="meta-chip"><?php echo e(number_format($logs->total())); ?> <?php echo e(Str::plural('activity', $logs->total())); ?></span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">Date / time</th>
                        <th scope="col">Activity</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Action by</th>
                        <th scope="col">IP address</th>
                        <th scope="col" class="text-end">Properties</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $subjectName = $log->subject_type ? class_basename($log->subject_type) : 'System';
                            $properties = json_encode(
                                $log->properties ?? (object) [],
                                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                            );
                        ?>
                        <tr>
                            <td class="text-nowrap">
                                <span class="d-block"><?php echo e($log->created_at?->format('d M Y') ?? '—'); ?></span>
                                <span class="text-secondary small"><?php echo e($log->created_at?->format('H:i:s')); ?> · <?php echo e($log->created_at?->diffForHumans()); ?></span>
                            </td>
                            <td style="min-width: 260px;">
                                <span class="d-block text-gray-9"><?php echo e($log->description); ?></span>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <span class="role-chip"><?php echo e($log->event ?: 'event'); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->log_name): ?>
                                        <span class="meta-chip"><?php echo e($log->log_name); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong class="d-block"><?php echo e($subjectName); ?></strong>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->subject_id): ?>
                                    <code>#<?php echo e($log->subject_id); ?></code>
                                <?php else: ?>
                                    <span class="text-secondary small">No model</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->causer instanceof \App\Models\User): ?>
                                    <a href="<?php echo e(route('admin.users.show', $log->causer)); ?>" class="fw-semibold d-block"><?php echo e($log->causer->name); ?></a>
                                    <span class="text-secondary small"><?php echo e($log->causer->email); ?></span>
                                <?php elseif($log->causer): ?>
                                    <span class="fw-semibold d-block"><?php echo e(class_basename($log->causer_type)); ?></span>
                                    <code>#<?php echo e($log->causer_id); ?></code>
                                <?php else: ?>
                                    <span class="status-badge status-inactive"><i class="ti ti-settings" aria-hidden="true"></i>System</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td><code><?php echo e(data_get($log->properties, 'request.ip') ?: '—'); ?></code></td>
                            <td>
                                <div class="action-group">
                                    <button type="button"
                                            class="action-btn js-activity-properties"
                                            title="View properties"
                                            aria-label="View properties for activity <?php echo e($log->id); ?>"
                                            data-description="<?php echo e($log->description); ?>"
                                            data-properties="<?php echo e($properties); ?>">
                                        <i class="ti ti-code-dots" aria-hidden="true"></i>
                                    </button>
                                    <a href="<?php echo e(route('admin.activity-logs.show', $log)); ?>" class="action-btn" title="Open activity" aria-label="Open activity <?php echo e($log->id); ?>">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="ti ti-activity-heartbeat" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No matching activity</strong>
                                Adjust the filters to broaden the audit trail.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logs->hasPages()): ?>
            <div class="card-footer d-flex flex-wrap align-items-center gap-3">
                <span class="text-secondary small">
                    Showing <?php echo e($logs->firstItem() ?? 0); ?>–<?php echo e($logs->lastItem() ?? 0); ?> of <?php echo e($logs->total()); ?>

                </span>
                <div class="ms-auto"><?php echo e($logs->onEachSide(1)->links()); ?></div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<div class="modal fade" id="activity-properties-modal" tabindex="-1" aria-labelledby="activity-properties-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-18" id="activity-properties-title">Activity properties</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <pre class="json-viewer" id="activity-properties-content">{}</pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('activity-properties-modal');
        const titleElement = document.getElementById('activity-properties-title');
        const contentElement = document.getElementById('activity-properties-content');

        if (!modalElement || !titleElement || !contentElement) {
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        document.querySelectorAll('.js-activity-properties').forEach(function (button) {
            button.addEventListener('click', function () {
                titleElement.textContent = this.dataset.description || 'Activity properties';

                try {
                    contentElement.textContent = JSON.stringify(JSON.parse(this.dataset.properties || '{}'), null, 2);
                } catch (error) {
                    contentElement.textContent = this.dataset.properties || '{}';
                }

                modal.show();
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\admin\activity\index.blade.php ENDPATH**/ ?>