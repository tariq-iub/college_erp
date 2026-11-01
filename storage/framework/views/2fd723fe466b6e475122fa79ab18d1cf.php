<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'columns' => 4,
    'bordered' => true,
    'layout' => 'grid',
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
    'columns' => 4,
    'bordered' => true,
    'layout' => 'grid',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $columnClasses = match ((int) $columns) {
        1 => 'ndb:grid-cols-1',
        2 => 'ndb:grid-cols-1 ndb:@xs:grid-cols-2',
        4 => 'ndb:grid-cols-1 ndb:@xs:grid-cols-2 ndb:@2xl:grid-cols-4',
        default => throw new \InvalidArgumentException("Unsupported inspector fact column count [{$columns}]."),
    };
    $layoutClasses = match ($layout) {
        'grid' => "ndb:grid ndb:gap-x-6 ndb:gap-y-3 {$columnClasses}",
        'inline' => 'ndb:flex ndb:flex-wrap ndb:items-baseline ndb:gap-x-6 ndb:gap-y-2',
        default => throw new \InvalidArgumentException("Unknown inspector fact layout [{$layout}]."),
    };
    $borderClasses = $bordered
        ? 'ndb:border-b ndb:border-zinc-200/90 ndb:pb-3 ndb:sm:pb-4 ndb:dark:border-zinc-800'
        : '';
?>

<dl
    data-ndb-inspector-facts="<?php echo e($layout); ?>"
    <?php echo e($attributes->class("ndb:min-w-0 ndb:border-t-0 ndb:bg-transparent ndb:pt-0 ndb:text-zinc-700 ndb:dark:text-zinc-200 {$layoutClasses} {$borderClasses}")); ?>

>
    <?php echo e($slot); ?>

</dl>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-facts.blade.php ENDPATH**/ ?>