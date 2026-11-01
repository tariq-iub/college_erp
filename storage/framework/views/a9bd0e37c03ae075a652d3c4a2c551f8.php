<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label']));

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

foreach (array_filter((['label']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php foreach ((['layout' => 'grid']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>

<?php
    $inline = $layout === 'inline';
    $valueClasses = 'ndb:min-w-0 ndb:break-words ndb:bg-transparent ndb:text-sm ndb:text-zinc-800 ndb:dark:text-zinc-200'.($inline ? '' : ' ndb:mt-1');
?>

<div
    data-ndb-inspector-fact
    <?php echo e($attributes->class(['ndb:min-w-0 ndb:bg-transparent', 'ndb:flex ndb:flex-wrap ndb:items-baseline ndb:gap-x-2 ndb:gap-y-1' => $inline])); ?>

>
    <dt class="ndb:bg-transparent ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400">
        <?php echo e($label); ?>

    </dt>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?>
        <dd <?php echo e($value->attributes->class($valueClasses)); ?>><?php echo e($value); ?></dd>
    <?php else: ?>
        <dd class="<?php echo e($valueClasses); ?>"><?php echo e($slot); ?></dd>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-fact.blade.php ENDPATH**/ ?>