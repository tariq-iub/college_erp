<?php $__env->startSection('title', 'Forgot Password'); ?>

<?php $__env->startSection('content'); ?>
<main class="auth-shell">
    <section class="auth-single-card" aria-labelledby="reset-title">
        <a href="<?php echo e(route('login')); ?>" class="auth-brand auth-brand-dark">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
            <span><?php echo e(config('app.name')); ?></span>
        </a>
        <div class="resource-tree-icon mx-auto mb-3" style="width: 56px; height: 56px;">
            <i class="ti ti-mail-forward fs-24" aria-hidden="true"></i>
        </div>
        <h1 id="reset-title" class="fs-26 mb-2 text-center">Reset your password</h1>
        <p class="text-secondary text-center mb-4">Enter your account email and we will send a secure reset link.</p>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
            <div class="alert alert-success" role="status"><?php echo e(session('status')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert alert-danger" role="alert"><?php echo e($errors->first()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.email')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="ti ti-send me-2" aria-hidden="true"></i>Email reset link
            </button>
        </form>
        <a class="btn btn-outline-secondary w-100 mt-3" href="<?php echo e(route('login')); ?>">
            <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to sign in
        </a>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\auth\forgot-password.blade.php ENDPATH**/ ?>