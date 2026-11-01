<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['scope']));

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

foreach (array_filter((['scope']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $metrics = [
        [
            'key' => 'queries',
            'inspector' => 'queries',
            'label' => 'Queries',
            'shortLabel' => 'QRY',
            'value' => 'summary.query_count',
            'ariaLabel' => 'Open query details',
        ],
        [
            'key' => 'duration',
            'inspector' => 'request',
            'label' => 'Time',
            'shortLabel' => 'Time',
            'value' => 'summary.duration_label',
            'ariaLabel' => 'Open request timing',
        ],
        [
            'key' => 'memory',
            'inspector' => null,
            'label' => 'Peak MB',
            'shortLabel' => 'MB',
            'value' => 'summary.peak_memory_mb',
        ],
    ];
?>

<div
    data-ndb-mobile-request-metrics="<?php echo e($scope); ?>"
    role="group"
    aria-label="Request metrics"
    <?php echo e($attributes->class('ndb:grid ndb:w-[8.25rem] ndb:flex-none ndb:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_minmax(0,1fr)] ndb:items-stretch ndb:min-[360px]:w-36')); ?>

>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $metrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metric['inspector']): ?>
            <button
                type="button"
                data-ndb-mobile-toolbar-metric="<?php echo e($metric['key']); ?>"
                data-ndb-mobile-toolbar-metric-scope="<?php echo e($scope); ?>"
                @click="inspectorOpen ? inspector.selectInspector(<?php echo \Illuminate\Support\Js::from($metric['inspector'])->toHtml() ?>) : openInspector(<?php echo \Illuminate\Support\Js::from($metric['inspector'])->toHtml() ?>)"
                aria-label="<?php echo e($metric['ariaLabel']); ?>"
                class="ndb:relative ndb:flex ndb:min-h-11 ndb:min-w-0 ndb:flex-col ndb:items-center ndb:justify-center ndb:rounded-lg ndb:transition-colors ndb:hover:bg-zinc-100/80 ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:hover:bg-white/10"
            >
        <?php else: ?>
            <div
                data-ndb-mobile-toolbar-metric="<?php echo e($metric['key']); ?>"
                data-ndb-mobile-toolbar-metric-scope="<?php echo e($scope); ?>"
                class="ndb:relative ndb:flex ndb:min-h-11 ndb:min-w-0 ndb:flex-col ndb:items-center ndb:justify-center"
            >
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span
            data-ndb-mobile-toolbar-summary="<?php echo e($metric['key']); ?>"
            class="ndb:block ndb:max-w-full ndb:truncate ndb:text-xs ndb:font-bold ndb:leading-4 ndb:tabular-nums <?php echo e($metric['key'] === 'duration' ? 'ndb:tracking-[-0.04em] ndb:max-[359px]:tracking-[-0.1em]' : ''); ?>"
            x-text="<?php echo e($metric['value']); ?>"
        ></span>
        <span
            data-ndb-mobile-toolbar-metric-label="<?php echo e($metric['key']); ?>"
            class="ndb:block ndb:max-w-full ndb:truncate ndb:text-xs ndb:font-semibold ndb:leading-[14px] ndb:uppercase ndb:tracking-normal ndb:text-zinc-400"
        ><?php echo e($metric['shortLabel']); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metric['inspector']): ?>
        </button>
        <?php else: ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/mobile-request-metrics.blade.php ENDPATH**/ ?>