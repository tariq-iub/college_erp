<?php $__env->startSection('title', __('Server Error')); ?>

<?php $__env->startSection('content'); ?>
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="<?php echo e(url('/')); ?>" class="error-brand">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            <span><?php echo e(config('app.name')); ?></span>
        </a>
        <img src="<?php echo e(asset('assets/img/authentication/error-500.png')); ?>" class="error-illustration" alt="Server error illustration">
        <div class="error-code">Error 500</div>
        <h1 id="error-title">Internal server error</h1>
        <p>The server encountered an unexpected condition. The issue has been recorded; please try again later.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="<?php echo e(url('/')); ?>" class="btn btn-primary"><i class="ti ti-home me-2" aria-hidden="true"></i>Application home</a>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\errors\500.blade.php ENDPATH**/ ?>