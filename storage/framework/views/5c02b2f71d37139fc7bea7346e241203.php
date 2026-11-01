<?php $__env->startSection('content'); ?>
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="<?php echo e(url('/')); ?>" class="error-brand">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            <span><?php echo e(config('app.name')); ?></span>
        </a>

        <div class="resource-tree-icon mx-auto mb-4" style="width: 84px; height: 84px; border-radius: 22px;">
            <i class="ti ti-alert-triangle fs-36" aria-hidden="true"></i>
        </div>
        <div class="error-code">Error <?php echo $__env->yieldContent('code'); ?></div>
        <h1 id="error-title"><?php echo $__env->yieldContent('message'); ?></h1>
        <p><?php echo $__env->yieldContent('description', 'The request could not be completed. Please try again or return to the application.'); ?></p>

        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back
            </a>
            <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">
                <i class="ti ti-home me-2" aria-hidden="true"></i>Application home
            </a>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\errors\minimal.blade.php ENDPATH**/ ?>