<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'code' => false,
    'label' => null,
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
    'code' => false,
    'label' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    data-ndb-inspector-source-fact
    <?php echo e($attributes->class('ndb:grid ndb:min-w-0 ndb:gap-1 ndb:border-0 ndb:bg-transparent ndb:px-0 ndb:py-3 ndb:text-sm ndb:text-zinc-700 ndb:@sm:grid-cols-[8rem_minmax(0,1fr)] ndb:@sm:items-baseline ndb:@sm:gap-4 ndb:dark:text-zinc-200')); ?>

>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($term)): ?>
        <dt <?php echo e($term->attributes->class('ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400')); ?>>
            <?php echo e($term); ?>

        </dt>
    <?php else: ?>
        <dt class="ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400"><?php echo e($label); ?></dt>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <dd class="ndb:min-w-0 ndb:break-words ndb:text-sm ndb:leading-5 ndb:text-zinc-700 ndb:dark:text-zinc-200">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($code): ?>
                <code <?php echo e($value->attributes->class('ndb:block ndb:min-w-0 ndb:break-all ndb:font-mono ndb:text-xs')); ?>><?php echo e($value); ?></code>
            <?php else: ?>
                <span <?php echo e($value->attributes->class('ndb:block ndb:min-w-0')); ?>><?php echo e($value); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($code): ?>
                <code class="ndb:block ndb:min-w-0 ndb:break-all ndb:font-mono ndb:text-xs"><?php echo e($slot); ?></code>
            <?php else: ?>
                <?php echo e($slot); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </dd>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-source-fact.blade.php ENDPATH**/ ?>