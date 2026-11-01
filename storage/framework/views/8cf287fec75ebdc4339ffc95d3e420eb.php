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
    data-ndb-http-client-item="<?php echo e($item['execution']); ?>"
    data-ndb-execution="<?php echo e($item['execution']); ?>"
    data-ndb-duration="<?php echo e(is_numeric($item['duration_ms'] ?? null) ? $item['duration_ms'] : -1); ?>"
    data-ndb-failed="<?php echo e(($item['failed'] ?? false) ? 'true' : 'false'); ?>"
    data-ndb-slow="<?php echo e(($item['slow'] ?? false) ? 'true' : 'false'); ?>"
    data-ndb-search="<?php echo e($item['search']); ?>"
    @click="selectHttpClientRequest(<?php echo e($item['execution']); ?>)"
    :aria-pressed="httpClientSelected === <?php echo e($item['execution']); ?>"
    :class="httpClientSelected === <?php echo e($item['execution']); ?>

        ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
        : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
    class="ndb:grid ndb:h-auto ndb:w-full ndb:grid-cols-[3rem_minmax(0,1fr)_3.5rem_4.75rem] ndb:items-center ndb:gap-x-2 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500"
>
    <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['dataNdbHttpClientMethod' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-http-client-method' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php echo e($item['method']); ?>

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
    <span :title="<?php echo e(\Illuminate\Support\Js::from($item['url'])); ?>" class="ndb:min-w-0">
        <span
            data-ndb-http-client-host
            class="ndb:block ndb:truncate ndb:text-xs ndb:font-bold ndb:text-zinc-800 ndb:dark:text-zinc-100"
        ><?php echo e($item['host']); ?></span>
        <span class="ndb:mt-0.5 ndb:block ndb:truncate ndb:text-[11px] ndb:text-zinc-500 ndb:dark:text-zinc-400"><?php echo e($item['path']); ?><?php echo e($item['query'] !== null ? '?'.$item['query'] : ''); ?></span>
    </span>
    <span
        data-ndb-http-client-list-status
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:w-full ndb:text-right ndb:text-[11px] ndb:font-bold ndb:tabular-nums',
            'ndb:text-red-600 ndb:dark:text-red-300' => $item['failed'] ?? false,
            'ndb:text-zinc-500 ndb:dark:text-zinc-400' => ! ($item['failed'] ?? false),
        ]); ?>"
    ><?php echo e($item['list_status_label']); ?></span>
    <span data-ndb-http-client-list-duration class="ndb:flex ndb:min-w-0 ndb:items-center ndb:justify-end">
        <span
            class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'ndb:whitespace-nowrap ndb:text-[11px] ndb:font-semibold ndb:tabular-nums',
                'ndb:text-amber-600 ndb:dark:text-amber-300' => $item['slow'] ?? false,
                'ndb:text-zinc-500 ndb:dark:text-zinc-400' => ! ($item['slow'] ?? false),
            ]); ?>"
        ><?php echo e($item['duration_label']); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['slow'] ?? false): ?>
            <span class="ndb:sr-only">Slow request</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </span>
</button>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-list-item.blade.php ENDPATH**/ ?>