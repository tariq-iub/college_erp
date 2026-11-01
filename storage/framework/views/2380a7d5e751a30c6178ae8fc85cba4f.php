<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'showSearch',
    'layout' => 'responsive',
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
    'showSearch',
    'layout' => 'responsive',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    if (! in_array($layout, ['responsive', 'compact'], true)) {
        throw new \InvalidArgumentException("Unknown inspector list controls layout [{$layout}].");
    }

    $hasLeading = isset($leading);
    $hasFilter = isset($filter);
    $hasSecondaryFilter = isset($secondaryFilter);
    $isCompact = $layout === 'compact';
?>

<div
    data-ndb-inspector-list-controls
    <?php echo e($attributes->class([
            'ndb:grid ndb:items-start ndb:gap-x-2 ndb:gap-y-3',
            'ndb:grid-cols-2' => $hasSecondaryFilter && $isCompact,
            'ndb:grid-cols-2 ndb:sm:grid-cols-[minmax(0,1fr)_minmax(8.75rem,0.35fr)_minmax(8.75rem,0.35fr)]' => $hasSecondaryFilter && ! $isCompact,
            'ndb:grid-cols-[minmax(0,1fr)_8.75rem]' => $hasFilter && ! $hasSecondaryFilter,
            'ndb:grid-cols-1' => ! $hasFilter && ! $hasSecondaryFilter,
        ])); ?>

>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($leading)): ?>
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:min-w-0 ndb:self-center',
            'ndb:col-span-full' => $showSearch,
        ]); ?>">
            <?php echo e($leading); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSearch && isset($search)): ?>
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:min-w-0',
            'ndb:col-span-full' => ! $hasFilter && ! $hasSecondaryFilter,
            'ndb:col-span-2' => $hasSecondaryFilter,
            'ndb:sm:col-span-1' => $hasSecondaryFilter && ! $isCompact,
        ]); ?>">
            <?php echo e($search); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($filter)): ?>
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ndb:min-w-0', 'ndb:col-span-2' => ! $showSearch && ! $hasLeading]); ?>"><?php echo e($filter); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($secondaryFilter)): ?>
        <div class="ndb:min-w-0"><?php echo e($secondaryFilter); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-list-controls.blade.php ENDPATH**/ ?>