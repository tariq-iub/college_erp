<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'active',
    'direction',
    'align' => 'left',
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
    'label',
    'active',
    'direction',
    'align' => 'left',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    if (! in_array($align, ['left', 'right'], true)) {
        throw new \InvalidArgumentException("Unknown inspector sort heading alignment [{$align}].");
    }
?>

<button
    type="button"
    x-bind:aria-pressed="<?php echo e($active); ?>"
    x-bind:class="<?php echo e($active); ?>

        ? 'ndb:text-indigo-600 ndb:dark:text-indigo-300'
        : 'ndb:text-zinc-400 ndb:hover:text-zinc-600 ndb:dark:hover:text-zinc-300'"
    <?php echo e($attributes->class([
            'ndb:inline-flex ndb:min-h-5 ndb:items-center ndb:gap-1 ndb:transition-colors ndb:focus-visible:rounded ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500',
            'ndb:justify-start' => $align === 'left',
            'ndb:justify-end' => $align === 'right',
        ])); ?>

>
    <span aria-hidden="true" data-ndb-sort-indicator class="ndb:relative ndb:size-3 ndb:shrink-0">
        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','size' => '3','xShow.important' => ''.e($active).'','xBind:class' => ''.e($direction).' === \'asc\' ? \'ndb:rotate-180\' : \'\'','class' => 'ndb:absolute ndb:inset-0 ndb:transition-transform']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => '3','x-show.important' => ''.e($active).'','x-bind:class' => ''.e($direction).' === \'asc\' ? \'ndb:rotate-180\' : \'\'','class' => 'ndb:absolute ndb:inset-0 ndb:transition-transform']); ?>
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
    </span>
    <span aria-hidden="true"><?php echo e($label); ?></span>
    <span
        class="ndb:sr-only"
        x-text="<?php echo e($active); ?>

            ? <?php echo e(\Illuminate\Support\Js::from($label)); ?> + ', sorted ' + (<?php echo e($direction); ?> === 'asc' ? 'ascending' : 'descending')
            : <?php echo e(\Illuminate\Support\Js::from($label)); ?> + ', not sorted'"
    ></span>
</button>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-sort-heading.blade.php ENDPATH**/ ?>