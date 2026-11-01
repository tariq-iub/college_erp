<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'resetOn' => null,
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
    'resetOn' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<details
    data-ndb-inspector-disclosure
    x-data="{ newdebugbarDisclosureOpen: false }"
    @toggle="
        newdebugbarDisclosureOpen = $el.open;
        if ($el.open) $nextTick(() => window.newDebugBarHighlight?.($el));
    "
    <?php if($resetOn !== null): ?>
        x-effect="<?php echo e($resetOn); ?>; $el.open = false; newdebugbarDisclosureOpen = false"
    <?php endif; ?>
    <?php echo e($attributes->class('ndb:group/disclosure ndb:min-w-0 ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800')); ?>

>
    <summary class="ndb:flex ndb:min-h-11 ndb:cursor-pointer ndb:list-none ndb:items-center ndb:gap-3 ndb:rounded-md ndb:py-3 ndb:text-sm ndb:font-medium ndb:text-zinc-700 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-200 ndb:[&::-webkit-details-marker]:hidden">
        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','size' => '3.5','class' => 'ndb:shrink-0 ndb:-rotate-90 ndb:text-zinc-400 ndb:transition-transform ndb:group-open/disclosure:rotate-0 ndb:motion-reduce:transition-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => '3.5','class' => 'ndb:shrink-0 ndb:-rotate-90 ndb:text-zinc-400 ndb:transition-transform ndb:group-open/disclosure:rotate-0 ndb:motion-reduce:transition-none']); ?>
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
        <span class="ndb:min-w-0 ndb:flex-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($summary)): ?>
                <?php echo e($summary); ?>

            <?php else: ?>
                <?php echo e($label); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($count)): ?>
            <span <?php echo e($count->attributes->class('ndb:shrink-0 ndb:text-xs ndb:font-normal ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400')); ?>><?php echo e($count); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </summary>
    <template x-if="newdebugbarDisclosureOpen">
        <div data-ndb-inspector-disclosure-content class="ndb:min-w-0 ndb:pb-4 ndb:text-sm"><?php echo e($slot); ?></div>
    </template>
</details>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-disclosure.blade.php ENDPATH**/ ?>