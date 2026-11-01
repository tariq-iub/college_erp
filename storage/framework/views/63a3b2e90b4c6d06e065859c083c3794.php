<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'variant' => 'tabs',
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
    'variant' => 'tabs',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $classes = match ($variant) {
        'tabs' => 'ndb:flex ndb:gap-1 ndb:overflow-x-auto',
        'segmented' => 'ndb:grid ndb:auto-cols-fr ndb:grid-flow-col ndb:gap-0.5 ndb:overflow-x-auto ndb:rounded-lg ndb:border ndb:border-zinc-200/90 ndb:bg-zinc-100/80 ndb:p-0.5 ndb:dark:border-zinc-800 ndb:dark:bg-zinc-900/80',
        default => throw new \InvalidArgumentException("Unknown filter tabs variant [{$variant}]."),
    };
?>

<div
    role="group"
    aria-label="<?php echo e($label); ?>"
    data-ndb-filter-tabs
    data-ndb-filter-tabs-variant="<?php echo e($variant); ?>"
    <?php echo e($attributes->class($classes)); ?>

>
    <?php echo e($slot); ?>

</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\filter-tabs.blade.php ENDPATH**/ ?>