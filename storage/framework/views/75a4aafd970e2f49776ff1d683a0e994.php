<?php $__env->startSection('title', __('Unauthorized')); ?>

<?php $__env->startSection('content'); ?>
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="<?php echo e(url('/')); ?>" class="error-brand">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            <span><?php echo e(config('app.name')); ?></span>
        </a>
        <img src="<?php echo e(asset('assets/img/authentication/error-401.png')); ?>" class="error-illustration" alt="Unauthorized access illustration">
        <div class="error-code">Error 401</div>
        <h1 id="error-title">Unauthorized access</h1>
        <p>Your session or credentials do not permit access to this resource. Sign in again with an authorized account.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="<?php echo e(url('/login')); ?>" class="btn btn-primary"><i class="ti ti-login me-2" aria-hidden="true"></i>Sign in</a>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\errors\401.blade.php ENDPATH**/ ?>