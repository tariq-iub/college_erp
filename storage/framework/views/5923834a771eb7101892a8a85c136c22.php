<?php $__env->startSection('title', 'Sign In'); ?>

<?php $__env->startSection('content'); ?>
<main class="auth-shell">
    <div class="auth-card">
        <section class="auth-intro" aria-labelledby="auth-intro-title">
            <a href="<?php echo e(route('login')); ?>" class="auth-brand">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
                <span><?php echo e(config('app.name')); ?></span>
            </a>
            <div>
                <span class="auth-eyebrow">Institutional administration</span>
                <h1 id="auth-intro-title">Secure access to your college operations.</h1>
                <p>Manage users, roles, authorized menus, reports, and audit history from one protected workspace.</p>
            </div>
            <div class="auth-security-note">
                <i class="ti ti-shield-lock" aria-hidden="true"></i>
                <span>Role-based access with audited activity</span>
            </div>
        </section>

        <section class="auth-form-panel" aria-labelledby="sign-in-title">
            <div class="auth-mobile-brand">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="">
                <span><?php echo e(config('app.name')); ?></span>
            </div>
            <div class="mb-4">
                <h2 id="sign-in-title" class="fs-26 mb-2">Welcome back</h2>
                <p class="text-secondary mb-0">Sign in with your authorized account.</p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="ti ti-alert-triangle me-2" aria-hidden="true"></i><?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus>
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <label for="password" class="form-label">Password</label>
                        <a href="<?php echo e(route('password.request')); ?>" class="small fw-semibold">Forgot password?</a>
                    </div>
                    <input id="password" class="form-control" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in on this device</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-login me-2" aria-hidden="true"></i>Sign in
                </button>
            </form>
        </section>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views/auth/login.blade.php ENDPATH**/ ?>