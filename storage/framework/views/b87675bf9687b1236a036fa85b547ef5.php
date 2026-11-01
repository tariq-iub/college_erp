<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item']));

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

foreach (array_filter((['item']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<button
    type="button"
    data-ndb-cache-item="<?php echo e($item['execution']); ?>"
    data-ndb-cache-execution="<?php echo e($item['execution']); ?>"
    data-ndb-cache-category="<?php echo e($item['category']); ?>"
    data-ndb-cache-failed="<?php echo e(($item['failed'] ?? false) ? 'true' : 'false'); ?>"
    data-ndb-cache-search-text="<?php echo e($item['search']); ?>"
    @click="selectCacheOperation(<?php echo e($item['execution']); ?>)"
    :aria-pressed="cacheSelected === <?php echo e($item['execution']); ?>"
    :class="cacheSelected === <?php echo e($item['execution']); ?>

        ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
        : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
    class="ndb:grid ndb:h-auto ndb:w-full ndb:grid-cols-[4rem_minmax(0,1fr)_4.75rem] ndb:items-center ndb:gap-x-2 ndb:gap-y-0.5 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500"
>
    <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['wide' => true,'dataNdbCacheOperation' => true,'class' => 'ndb:col-start-1 ndb:row-span-2 ndb:row-start-1 ndb:self-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wide' => true,'data-ndb-cache-operation' => true,'class' => 'ndb:col-start-1 ndb:row-span-2 ndb:row-start-1 ndb:self-center']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php echo e($item['operation_label']); ?>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $attributes = $__attributesOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__attributesOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $component = $__componentOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__componentOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
    <span
        data-ndb-cache-key
        :title="<?php echo e(\Illuminate\Support\Js::from($item['key_label'])); ?>"
        class="ndb:col-start-2 ndb:row-start-1 ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-semibold ndb:text-zinc-800 ndb:dark:text-zinc-200"
    ><?php echo e($item['key_label']); ?></span>
    <span
        data-ndb-cache-result
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:col-start-3 ndb:row-start-1 ndb:w-full ndb:text-right ndb:text-xs ndb:font-bold',
            'ndb:text-red-600 ndb:dark:text-red-300' => $item['failed'] ?? false,
            'ndb:text-amber-600 ndb:dark:text-amber-300' => ! ($item['failed'] ?? false) && in_array($item['result'], ['miss', 'flushed'], true),
            'ndb:text-zinc-500 ndb:dark:text-zinc-400' => ! ($item['failed'] ?? false) && ! in_array($item['result'], ['miss', 'flushed'], true),
        ]); ?>"
    ><?php echo e($item['result_label']); ?></span>
    <span class="ndb:col-start-2 ndb:row-start-2 ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
        <?php echo e($item['store_label']); ?>

    </span>
    <span
        data-ndb-cache-list-duration
        class="ndb:col-start-3 ndb:row-start-2 ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400"
    ><?php echo e($item['duration_label']); ?></span>
</button>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\cache-list-item.blade.php ENDPATH**/ ?>