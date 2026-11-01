<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'align' => 'center',
    'label',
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
    'align' => 'center',
    'label',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    [$containerClasses, $tabsClasses, $asideClasses] = match ($align) {
        'center' => [
            'ndb:grid ndb:grid-cols-1 ndb:justify-items-center ndb:gap-2 ndb:sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]',
            'ndb:sm:col-start-2',
            'ndb:sm:col-start-3 ndb:sm:row-start-1 ndb:sm:justify-self-end',
        ],
        'left' => [
            'ndb:flex ndb:flex-wrap ndb:items-center ndb:justify-between ndb:gap-2',
            '',
            'ndb:ml-auto',
        ],
        default => throw new \InvalidArgumentException("Unknown inspector detail tab alignment [{$align}]."),
    };
?>

<div <?php echo e($attributes->class("ndb:border-b ndb:border-zinc-200/90 ndb:px-3 ndb:py-2.5 ndb:sm:px-4 ndb:dark:border-zinc-800 {$containerClasses}")); ?>>
    <?php if (isset($component)) { $__componentOriginal40182f38a76530fb5c4f622ced947a81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal40182f38a76530fb5c4f622ced947a81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tabs','data' => ['label' => $label,'variant' => 'segmented','class' => 'ndb:min-w-0 '.e($tabsClasses).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($label),'variant' => 'segmented','class' => 'ndb:min-w-0 '.e($tabsClasses).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php echo e($slot); ?>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $attributes = $__attributesOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__attributesOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $component = $__componentOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__componentOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($aside)): ?>
        <div <?php echo e($aside->attributes->class($asideClasses)); ?>><?php echo e($aside); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-detail-tabs.blade.php ENDPATH**/ ?>