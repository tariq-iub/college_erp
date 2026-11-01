<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['copy' => null, 'copyExpression' => null]));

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

foreach (array_filter((['copy' => null, 'copyExpression' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $attributes = $attributes->class('ndb:inline-flex ndb:h-auto ndb:min-h-0 ndb:max-w-full ndb:items-center ndb:border-0 ndb:bg-transparent ndb:p-0 ndb:text-left ndb:text-xs ndb:font-semibold ndb:text-zinc-700 ndb:underline ndb:decoration-zinc-300 ndb:decoration-1 ndb:underline-offset-2 ndb:transition-colors ndb:hover:bg-transparent ndb:hover:text-zinc-950 ndb:hover:decoration-zinc-600 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-200 ndb:dark:decoration-zinc-600 ndb:dark:hover:bg-transparent ndb:dark:hover:text-white ndb:dark:hover:decoration-zinc-300');
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($copy !== null || $copyExpression !== null): ?>
    <?php if (isset($component)) { $__componentOriginalfc6affa6a36aad399f5e455ba57d8a06 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.copy-button','data' => ['copy' => $copy,'copyExpression' => $copyExpression,'dataNdbInspectorSourceLink' => true,'attributes' => $attributes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::copy-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($copy),'copy-expression' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($copyExpression),'data-ndb-inspector-source-link' => true,'attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($attributes)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?>
            <span <?php echo e($value->attributes->class('ndb:min-w-0 ndb:truncate')); ?>><?php echo e($value); ?></span>
        <?php else: ?>
            <span class="ndb:min-w-0 ndb:truncate"><?php echo e($slot); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
    <button type="button" data-ndb-inspector-source-link <?php echo e($attributes); ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?>
            <span <?php echo e($value->attributes->class('ndb:min-w-0 ndb:truncate')); ?>><?php echo e($value); ?></span>
        <?php else: ?>
            <span class="ndb:min-w-0 ndb:truncate"><?php echo e($slot); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-source-link.blade.php ENDPATH**/ ?>