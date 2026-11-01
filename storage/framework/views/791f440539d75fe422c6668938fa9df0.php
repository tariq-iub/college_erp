<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'summary',
    'itemCount',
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
    'summary',
    'itemCount',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $count = (int) ($summary['retained_count'] ?? $itemCount);
    $reads = (int) ($summary['reads'] ?? 0);
    $hits = (int) ($summary['hits'] ?? 0);
    $misses = (int) ($summary['misses'] ?? 0);
    $writes = (int) ($summary['writes'] ?? 0);
    $deletes = (int) ($summary['forgets'] ?? 0) + (int) ($summary['flushes'] ?? 0);
    $failures = (int) ($summary['failures'] ?? 0);
    $flushes = (int) ($summary['flushes'] ?? 0);
    $repeatedMisses = (int) ($summary['repeated_miss_count'] ?? 0);
    $hitRate = (float) ($summary['hit_rate'] ?? 0);
    $duration = (float) ($summary['duration_ms'] ?? 0);
    $filters = array_filter([
        'all' => ['All', $count],
        'reads' => ['Reads', $reads],
        'writes' => ['Writes', (int) ($summary['filter_counts']['writes'] ?? $writes)],
        'deletes' => ['Deletes', (int) ($summary['filter_counts']['deletes'] ?? $deletes)],
        'failed' => ['Failed', (int) ($summary['filter_counts']['failed'] ?? $failures)],
    ], fn (array $filter, string $key): bool => $key === 'all' || $filter[1] > 0, ARRAY_FILTER_USE_BOTH);
    $needsAttention = $failures > 0 || $flushes > 0 || $repeatedMisses > 0;
    $attentionParts = [];

    if ($failures > 0) {
        $attentionParts[] = number_format($failures).' failed '.\Illuminate\Support\Str::plural('operation', $failures);
    }

    if ($repeatedMisses > 0) {
        $attentionParts[] = number_format($repeatedMisses).' repeatedly missed '.\Illuminate\Support\Str::plural('key', $repeatedMisses);
    }

    if ($flushes > 0) {
        $attentionParts[] = number_format($flushes).' store '.\Illuminate\Support\Str::plural('flush', $flushes);
    }
?>

<div data-ndb-cache-summary class="ndb:flex ndb:items-start ndb:justify-between ndb:gap-3 ndb:sm:gap-4">
    <div class="ndb:min-w-0">
        <p class="ndb:text-xs ndb:font-bold ndb:text-zinc-700 ndb:dark:text-zinc-200">
            <?php echo e(number_format($count)); ?> <?php echo e(\Illuminate\Support\Str::plural('operation', $count)); ?>

            <span
                x-show.important="visibleCacheCount !== cacheOperations.length"
                class="ndb:ml-1 ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400"
            >
                <span data-ndb-cache-visible-count x-text="visibleCacheCount"></span>
                shown
            </span>
        </p>
        <p class="ndb:mt-0.5 ndb:text-xs ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400">
            <?php echo e(\NewDebugBar\Support\DurationFormatter::format($duration)); ?> total
        </p>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reads > 0): ?>
        <div class="ndb:shrink-0 ndb:text-right">
            <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'ndb:text-xs ndb:font-bold ndb:tabular-nums',
                'ndb:text-amber-700 ndb:dark:text-amber-300' => (bool) ($summary['high_miss_rate'] ?? false),
                'ndb:text-zinc-700 ndb:dark:text-zinc-200' => ! (bool) ($summary['high_miss_rate'] ?? false),
            ]); ?>">
                <?php echo e(number_format($hitRate, 1)); ?>% hit rate
            </p>
            <p class="ndb:mt-0.5 ndb:text-xs ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400">
                <?php echo e(number_format($hits)); ?> <?php echo e(\Illuminate\Support\Str::plural('hit', $hits)); ?>, <?php echo e(number_format($misses)); ?> <?php echo e(\Illuminate\Support\Str::plural('miss', $misses)); ?>

            </p>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsAttention): ?>
    <p
        data-ndb-cache-attention
        role="status"
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:flex ndb:items-start ndb:gap-2 ndb:text-xs ndb:font-medium ndb:leading-4',
            'ndb:text-red-700 ndb:dark:text-red-300' => $failures > 0,
            'ndb:text-amber-700 ndb:dark:text-amber-300' => $failures === 0,
        ]); ?>"
    >
        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'warning','size' => '3.5','class' => 'ndb:mt-px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'warning','size' => '3.5','class' => 'ndb:mt-px']); ?>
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
        <span>
            <strong class="ndb:font-bold">Cache needs attention.</strong>
            <?php echo e(ucfirst(implode(', ', $attentionParts))); ?>.
        </span>
    </p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => $itemCount >= 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($itemCount >= 5)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('search', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search cache operations','placeholder' => 'Search keys or stores','dataNdbCacheSearch' => true,'xModel' => 'cacheSearch','@input.debounce.100ms' => 'applyCacheView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search cache operations','placeholder' => 'Search keys or stores','data-ndb-cache-search' => true,'x-model' => 'cacheSearch','@input.debounce.100ms' => 'applyCacheView()']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8adfb31dbf4f25216bf161856a075c2)): ?>
<?php $attributes = $__attributesOriginala8adfb31dbf4f25216bf161856a075c2; ?>
<?php unset($__attributesOriginala8adfb31dbf4f25216bf161856a075c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8adfb31dbf4f25216bf161856a075c2)): ?>
<?php $component = $__componentOriginala8adfb31dbf4f25216bf161856a075c2; ?>
<?php unset($__componentOriginala8adfb31dbf4f25216bf161856a075c2); ?>
<?php endif; ?>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('filter', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter cache operations','dataNdbCacheFilter' => true,'xModel' => 'cacheFilter','@change' => 'setCacheFilter($event.target.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter cache operations','data-ndb-cache-filter' => true,'x-model' => 'cacheFilter','@change' => 'setCacheFilter($event.target.value)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter => [$label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($filter); ?>"><?php echo e($label); ?> (<?php echo e($count); ?>)</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2)): ?>
<?php $attributes = $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2; ?>
<?php unset($__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2)): ?>
<?php $component = $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2; ?>
<?php unset($__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2); ?>
<?php endif; ?>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal400c09e10729bbe23c93989a11b2d5ea)): ?>
<?php $attributes = $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea; ?>
<?php unset($__attributesOriginal400c09e10729bbe23c93989a11b2d5ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal400c09e10729bbe23c93989a11b2d5ea)): ?>
<?php $component = $__componentOriginal400c09e10729bbe23c93989a11b2d5ea; ?>
<?php unset($__componentOriginal400c09e10729bbe23c93989a11b2d5ea); ?>
<?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\cache-controls.blade.php ENDPATH**/ ?>