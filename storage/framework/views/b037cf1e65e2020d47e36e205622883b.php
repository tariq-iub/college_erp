<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'inspector',
    'queryExplains' => [],
    'queryExplainErrors' => [],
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
    'inspector',
    'queryExplains' => [],
    'queryExplainErrors' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $presenter = app(\NewDebugBar\Presentation\QueryRecordPresenter::class);
    $queryRecords = $presenter->withExplains(
        $inspector['payload']['records'] ?? $presenter->present($inspector['payload'] ?? []),
        $queryExplains,
        $queryExplainErrors,
    );
    $querySummary = is_array($inspector['summary'] ?? null) ? $inspector['summary'] : [];
    $queryFilters = $presenter->filters($queryRecords);
    $queryRetainedCount = $queryFilters['all'][1];
    $formatDuration = \NewDebugBar\Support\DurationFormatter::format(...);
?>

<div
    data-ndb-queries
    x-init="refresh()"
    @newdebugbar-query-explained.window="receiveQueryExplain($event.detail)"
    class="ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col"
>
    <script type="application/json" data-ndb-query-payload>
        <?php echo e(base64_encode(json_encode($queryRecords, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($queryRecords !== []): ?>
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbQueryWorkspace' => true,'class' => 'ndb:border-x-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-query-workspace' => true,'class' => 'ndb:border-x-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'queryDetailOpen','listRef' => 'queryList']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'queryDetailOpen','list-ref' => 'queryList']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
                    <p
                        data-ndb-query-summary
                        aria-live="polite"
                        aria-atomic="true"
                        class="ndb:min-w-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-700 ndb:dark:text-zinc-200"
                    >
                        <span data-ndb-query-summary-count>
                            <?php echo e(number_format($queryRetainedCount)); ?> <?php echo e(\Illuminate\Support\Str::plural('query', $queryRetainedCount)); ?>

                        </span>
                        <span
                            x-show.important="visibleQueryCount !== <?php echo e($queryRetainedCount); ?>"
                            class="ndb:ml-1 ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400"
                        >
                            <span data-ndb-query-visible-count x-text="visibleQueryCount"></span>
                            shown
                        </span>
                        <span
                            data-ndb-query-total-time
                            class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:font-medium ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400"
                        >
                            <?php echo e($formatDuration((float) ($querySummary['total_time_ms'] ?? 0))); ?> total
                        </span>
                    </p>

                    <?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('search', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search queries','placeholder' => 'Search SQL, bindings, or source','dataNdbQuerySearch' => true,'xModel' => 'querySearch','@input.debounce.100ms' => 'applyQueryView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search queries','placeholder' => 'Search SQL, bindings, or source','data-ndb-query-search' => true,'x-model' => 'querySearch','@input.debounce.100ms' => 'applyQueryView()']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter queries','dataNdbQueryFilter' => true,'xModel' => 'queryFilter','@change' => 'setQueryFilter($event.target.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter queries','data-ndb-query-filter' => true,'x-model' => 'queryFilter','@change' => 'setQueryFilter($event.target.value)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $queryFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter => [$label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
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
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('list', null, ['data-ndb-query-list' => true]); ?> 
                    <div
                        data-ndb-query-list-heading
                        class="ndb:sticky ndb:top-0 ndb:z-10 ndb:grid ndb:grid-cols-[3.5rem_minmax(0,1fr)_4.75rem] ndb:items-center ndb:gap-3 ndb:border-b ndb:border-zinc-200/90 ndb:bg-white/95 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:backdrop-blur-sm ndb:dark:border-zinc-800 ndb:dark:bg-zinc-950/95"
                    >
                        <span>Type</span>
                        <span>Query</span>
                        <span class="ndb:flex ndb:justify-end">
                            <?php if (isset($component)) { $__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-sort-heading','data' => ['label' => 'Time','align' => 'right','active' => 'querySort === \'duration\'','direction' => 'querySortDirection','dataNdbQuerySortHeading' => 'duration','@click' => 'toggleQuerySort(\'duration\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-sort-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Time','align' => 'right','active' => 'querySort === \'duration\'','direction' => 'querySortDirection','data-ndb-query-sort-heading' => 'duration','@click' => 'toggleQuerySort(\'duration\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2)): ?>
<?php $attributes = $__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2; ?>
<?php unset($__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2)): ?>
<?php $component = $__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2; ?>
<?php unset($__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2); ?>
<?php endif; ?>
                        </span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $queryRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $selectedClasses = match (true) {
                                $record['slow'] => 'ndb:bg-red-50/90 ndb:ring-1 ndb:ring-inset ndb:ring-red-200 ndb:dark:bg-red-950/35 ndb:dark:ring-red-900/80',
                                $record['repeated'] => 'ndb:bg-amber-50/90 ndb:ring-1 ndb:ring-inset ndb:ring-amber-200 ndb:dark:bg-amber-950/35 ndb:dark:ring-amber-900/80',
                                default => 'ndb:bg-indigo-50/90 ndb:ring-1 ndb:ring-inset ndb:ring-indigo-200 ndb:dark:bg-indigo-950/35 ndb:dark:ring-indigo-800/80',
                            };
                            $idleClasses = match (true) {
                                $record['slow'] => 'ndb:bg-red-50/70 ndb:hover:bg-red-100/75 ndb:dark:bg-red-950/25 ndb:dark:hover:bg-red-950/40',
                                $record['repeated'] => 'ndb:bg-amber-50/70 ndb:hover:bg-amber-100/75 ndb:dark:bg-amber-950/25 ndb:dark:hover:bg-amber-950/40',
                                default => 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60',
                            };
                        ?>
                        <button
                            type="button"
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'query-record-'.e($record['key']).''; ?>wire:key="query-record-<?php echo e($record['key']); ?>"
                            data-ndb-query-item="<?php echo e($record['key']); ?>"
                            data-ndb-query-key="<?php echo e($record['key']); ?>"
                            data-ndb-execution="<?php echo e($record['execution']); ?>"
                            data-ndb-duration="<?php echo e($record['duration_ms']); ?>"
                            data-ndb-query-type="<?php echo e($record['query_type']); ?>"
                            data-ndb-attention="<?php echo e($record['attention'] ? 'true' : 'false'); ?>"
                            data-ndb-slow="<?php echo e($record['slow'] ? 'true' : 'false'); ?>"
                            data-ndb-repeated="<?php echo e($record['repeated'] ? 'true' : 'false'); ?>"
                            data-ndb-search="<?php echo e($record['search']); ?>"
                            data-ndb-query-execution-count="<?php echo e($record['count']); ?>"
                            aria-controls="newdebugbar-query-detail"
                            <?php if($record['repeated']): ?> data-ndb-query-group="<?php echo e($record['key']); ?>" <?php endif; ?>
                            @click="selectQueryRecord(<?php echo e(\Illuminate\Support\Js::from($record['key'])); ?>)"
                            :aria-pressed="querySelected === <?php echo e(\Illuminate\Support\Js::from($record['key'])); ?>"
                            :class="querySelected === <?php echo e(\Illuminate\Support\Js::from($record['key'])); ?>

                                ? <?php echo e(\Illuminate\Support\Js::from($selectedClasses)); ?>

                                : <?php echo e(\Illuminate\Support\Js::from($idleClasses)); ?>"
                            class="ndb:grid ndb:h-auto ndb:w-full ndb:grid-cols-[3.5rem_minmax(0,1fr)_4.75rem] ndb:items-center ndb:gap-3 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500"
                        >
                            <span class="ndb:flex ndb:min-w-0 ndb:items-center">
                                <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['compact' => true,'dataNdbQueryTypeBadge' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['compact' => true,'data-ndb-query-type-badge' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <?php echo e($record['query_type']); ?>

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
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record['slow']): ?>
                                    <span class="ndb:sr-only"><?php echo e($record['repeated'] ? 'Slow repeated query.' : 'Slow query.'); ?></span>
                                <?php elseif($record['repeated']): ?>
                                    <span class="ndb:sr-only">Repeated query.</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>

                            <code
                                data-ndb-query-list-sql
                                title="<?php echo e($record['sql']); ?>"
                                class="ndb:block ndb:max-h-10 ndb:min-w-0 ndb:overflow-hidden ndb:break-words ndb:text-xs ndb:font-semibold ndb:leading-5 ndb:text-zinc-800 ndb:dark:text-zinc-200"
                            ><?php echo e($record['sql']); ?></code>

                            <span
                                data-ndb-query-list-outcome
                                class="ndb:flex ndb:min-w-0 ndb:flex-col ndb:items-end ndb:gap-0.5 ndb:text-right ndb:text-xs ndb:tabular-nums"
                            >
                                <span
                                    data-ndb-query-list-driver
                                    title="<?php echo e($record['driver']); ?>"
                                    class="ndb:h-auto ndb:max-w-full ndb:truncate ndb:bg-transparent ndb:[font-family:inherit] ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                ><?php echo e($record['driver']); ?></span>
                                <strong
                                    data-ndb-query-list-duration
                                    class="ndb:font-bold ndb:text-zinc-700 ndb:dark:text-zinc-200"
                                ><?php echo e($record['duration_label']); ?></strong>
                            </span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('empty', null, ['x-show.important' => 'visibleQueryCount === 0']); ?> 
                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No queries match these controls.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No queries match these controls.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $attributes = $__attributesOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__attributesOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $component = $__componentOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__componentOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
                 <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e)): ?>
<?php $attributes = $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e; ?>
<?php unset($__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4c4be6d116bb83bcac21444b0b3da76e)): ?>
<?php $component = $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e; ?>
<?php unset($__componentOriginal4c4be6d116bb83bcac21444b0b3da76e); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal0829f07bd8f9be24e4c409f6ee77a795 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0829f07bd8f9be24e4c409f6ee77a795 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.query-detail','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::query-detail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0829f07bd8f9be24e4c409f6ee77a795)): ?>
<?php $attributes = $__attributesOriginal0829f07bd8f9be24e4c409f6ee77a795; ?>
<?php unset($__attributesOriginal0829f07bd8f9be24e4c409f6ee77a795); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0829f07bd8f9be24e4c409f6ee77a795)): ?>
<?php $component = $__componentOriginal0829f07bd8f9be24e4c409f6ee77a795; ?>
<?php unset($__componentOriginal0829f07bd8f9be24e4c409f6ee77a795); ?>
<?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $attributes = $__attributesOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__attributesOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $component = $__componentOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__componentOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No database queries were captured for this request.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No database queries were captured for this request.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $attributes = $__attributesOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__attributesOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $component = $__componentOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__componentOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\query-inspector.blade.php ENDPATH**/ ?>