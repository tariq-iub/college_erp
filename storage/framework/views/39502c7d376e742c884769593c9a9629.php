<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => null,
    'tone' => 'default',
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
    'label' => null,
    'tone' => 'default',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    [$termClasses, $valueClasses] = match ($tone) {
        'default' => [
            'ndb:text-zinc-700 ndb:dark:text-zinc-200',
            'ndb:text-zinc-600 ndb:dark:text-zinc-300',
        ],
        'danger' => [
            'ndb:text-red-700 ndb:dark:text-red-300',
            'ndb:text-red-700 ndb:dark:text-red-300',
        ],
        default => throw new \InvalidArgumentException("Unknown inspector definition tone [{$tone}]."),
    };
?>

<div <?php echo e($attributes->class('ndb:grid ndb:min-w-0 ndb:gap-1 ndb:py-3 ndb:first:pt-0 ndb:@sm:grid-cols-[8rem_minmax(0,1fr)] ndb:@sm:gap-4')); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($term)): ?>
        <dt <?php echo e($term->attributes->class("ndb:text-xs ndb:font-medium {$termClasses}")); ?>><?php echo e($term); ?></dt>
    <?php else: ?>
        <dt class="ndb:text-xs ndb:font-medium <?php echo e($termClasses); ?>"><?php echo e($label); ?></dt>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?>
        <dd <?php echo e($value->attributes->class("ndb:min-w-0 ndb:break-words ndb:text-sm ndb:leading-5 {$valueClasses}")); ?>>
            <?php echo e($value); ?>

        </dd>
    <?php else: ?>
        <dd class="ndb:min-w-0 ndb:break-words ndb:text-sm ndb:leading-5 <?php echo e($valueClasses); ?>"><?php echo e($slot); ?></dd>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-definition-row.blade.php ENDPATH**/ ?>