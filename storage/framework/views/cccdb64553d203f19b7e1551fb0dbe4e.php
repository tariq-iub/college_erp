<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => null,
    'copy' => null,
    'copyExpression' => null,
    'iconClass' => 'ndb:size-4',
    'darkSurface' => false,
    'colorOnly' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name' => null,
    'copy' => null,
    'copyExpression' => null,
    'iconClass' => 'ndb:size-4',
    'darkSurface' => false,
    'colorOnly' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $attributes = $attributes->class([
        'ndb:inline-flex ndb:items-center ndb:justify-center ndb:text-zinc-500 ndb:transition ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:disabled:pointer-events-none ndb:disabled:opacity-25',
        'ndb:hover:bg-zinc-100 ndb:hover:text-zinc-950 ndb:dark:hover:text-white' => ! $colorOnly,
        'ndb:hover:text-indigo-600 ndb:dark:hover:text-indigo-300' => $colorOnly,
        'ndb:dark:text-zinc-300 ndb:dark:hover:bg-white/10' => $darkSurface && ! $colorOnly,
        'ndb:dark:text-zinc-300' => $darkSurface && $colorOnly,
        'ndb:dark:text-zinc-400 ndb:dark:hover:bg-zinc-800' => ! $darkSurface && ! $colorOnly,
        'ndb:dark:text-zinc-400' => ! $darkSurface && $colorOnly,
    ]);
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($copy !== null || $copyExpression !== null): ?>
    <?php if (isset($component)) { $__componentOriginalfc6affa6a36aad399f5e455ba57d8a06 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.copy-button','data' => ['copy' => $copy,'copyExpression' => $copyExpression,'icon' => $name ?? 'copy','iconClass' => $iconClass,'label' => $attributes->get('aria-label'),'attributes' => $attributes->except('aria-label')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::copy-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($copy),'copy-expression' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($copyExpression),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name ?? 'copy'),'icon-class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($iconClass),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($attributes->get('aria-label')),'attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($attributes->except('aria-label'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06)): ?>
<?php $attributes = $__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06; ?>
<?php unset($__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc6affa6a36aad399f5e455ba57d8a06)): ?>
<?php $component = $__componentOriginalfc6affa6a36aad399f5e455ba57d8a06; ?>
<?php unset($__componentOriginalfc6affa6a36aad399f5e455ba57d8a06); ?>
<?php endif; ?>
<?php else: ?>
    <button type="button" <?php echo e($attributes); ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($name): ?>
            <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => $name,'class' => $iconClass]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($iconClass)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/icon-button.blade.php ENDPATH**/ ?>