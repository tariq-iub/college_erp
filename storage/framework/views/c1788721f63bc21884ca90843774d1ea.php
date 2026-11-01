<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'compact' => false,
    'outlined' => false,
    'wide' => false,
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
    'compact' => false,
    'outlined' => false,
    'wide' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<span
    <?php echo e($attributes->class([
            'ndb:box-border ndb:flex ndb:h-auto ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-md ndb:bg-zinc-100/70 ndb:[font-family:inherit] ndb:font-bold ndb:uppercase ndb:tracking-wide ndb:text-zinc-600 ndb:dark:bg-white/10 ndb:dark:text-zinc-200',
            'ndb:w-14 ndb:px-1.5 ndb:py-px ndb:text-xs ndb:leading-4' => $compact,
            'ndb:px-2 ndb:py-0.5 ndb:text-xs' => ! $compact,
            'ndb:w-16' => ! $compact && $wide,
            'ndb:w-12' => ! $compact && ! $wide,
            'ndb:ring-1 ndb:ring-inset ndb:ring-zinc-200/70 ndb:dark:ring-zinc-700' => $outlined,
        ])); ?>

><?php echo e($slot); ?></span>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-operation-badge.blade.php ENDPATH**/ ?>