<?php
    $statusClasses = [
        'queued' => 'ndb:bg-sky-100 ndb:text-sky-700 ndb:dark:bg-sky-950 ndb:dark:text-sky-300',
        'delayed' => 'ndb:bg-amber-100 ndb:text-amber-700 ndb:dark:bg-amber-950 ndb:dark:text-amber-300',
        'processing' => 'ndb:bg-indigo-100 ndb:text-indigo-700 ndb:dark:bg-indigo-950 ndb:dark:text-indigo-300',
        'sent' => 'ndb:bg-emerald-100 ndb:text-emerald-700 ndb:dark:bg-emerald-950 ndb:dark:text-emerald-300',
        'completed' => 'ndb:bg-emerald-100 ndb:text-emerald-700 ndb:dark:bg-emerald-950 ndb:dark:text-emerald-300',
        'failed' => 'ndb:bg-red-100 ndb:text-red-700 ndb:dark:bg-red-950 ndb:dark:text-red-300',
        'waiting' => 'ndb:bg-amber-100 ndb:text-amber-700 ndb:dark:bg-amber-950 ndb:dark:text-amber-300',
    ];
    $formatDuration = \NewDebugBar\Support\DurationFormatter::format(...);
    $queueItems = $inspector['payload']['records'] ?? [];
    $queueCount = count($queueItems);
    $groupCounts = collect($queueItems)->countBy('status_group');
    $filters = array_filter([
        'all' => ['All', $queueCount],
        'waiting' => ['Waiting', (int) $groupCounts->get('waiting', 0)],
        'failed' => ['Failed', (int) $groupCounts->get('failed', 0)],
        'completed' => ['Completed', (int) $groupCounts->get('completed', 0)],
    ], static fn (array $filter, string $key): bool => $key === 'all' || $filter[1] > 0, ARRAY_FILTER_USE_BOTH);
    $totalDuration = (float) ($inspector['summary']['duration_ms'] ?? 0);
    $failureCount = (int) ($inspector['summary']['failed_count'] ?? 0);
    $waitingCount = (int) $groupCounts->get('waiting', 0);
    $summaryParts = [$formatDuration($totalDuration).' total'];

    if ($waitingCount > 0) {
        $summaryParts[] = number_format($waitingCount).' waiting';
    }

    if ($failureCount > 0) {
        $summaryParts[] = number_format($failureCount).' '.\Illuminate\Support\Str::plural('failure', $failureCount);
    }
?>

<div
    data-ndb-queue
    x-init="refresh()"
    class="ndb:border-l-0 ndb:bg-transparent ndb:text-zinc-950 ndb:dark:text-white ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col"
>
    <script type="application/json" data-ndb-queue-payload>
        <?php echo e(base64_encode(json_encode($queueItems, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($queueItems !== []): ?>
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbQueueWorkspace' => true,'class' => 'ndb:border-x-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-queue-workspace' => true,'class' => 'ndb:border-x-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'queueDetailOpen','listRef' => 'queueList']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'queueDetailOpen','list-ref' => 'queueList']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
                    <div class="ndb:flex ndb:items-start ndb:justify-between ndb:gap-3">
                        <div class="ndb:min-w-0">
                            <p class="ndb:text-xs ndb:font-bold ndb:text-zinc-700 ndb:dark:text-zinc-200">
                                <?php echo e(number_format($queueCount)); ?> <?php echo e(\Illuminate\Support\Str::plural('job', $queueCount)); ?>

                                <span
                                    x-show.important="visibleQueueCount !== queueActivities.length"
                                    class="ndb:ml-1 ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                ><span data-ndb-queue-visible-count x-text="visibleQueueCount"></span> shown</span>
                            </p>
                            <p class="ndb:mt-0.5 ndb:text-xs ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                <?php echo e(implode(', ', $summaryParts)); ?>

                            </p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($profile['background_activity']['pending'] ?? false) === true): ?>
                            <button
                                type="button"
                                data-ndb-background-refresh
                                @click="refreshBackgroundActivity(true)"
                                class="ndb:inline-flex ndb:h-9 ndb:min-h-0 ndb:shrink-0 ndb:items-center ndb:gap-1.5 ndb:rounded-lg ndb:border ndb:border-zinc-200 ndb:bg-transparent ndb:px-2.5 ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:border-zinc-700 ndb:dark:text-indigo-300"
                            >
                                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'activity','size' => '3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'activity','size' => '3.5']); ?>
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
                                Check worker
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => $queueCount >= 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($queueCount >= 5)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('search', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search queue activity','placeholder' => 'Search jobs or queues','dataNdbQueueSearch' => true,'xModel' => 'queueSearch','@input.debounce.100ms' => 'applyQueueView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search queue activity','placeholder' => 'Search jobs or queues','data-ndb-queue-search' => true,'x-model' => 'queueSearch','@input.debounce.100ms' => 'applyQueueView()']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter queue activity','dataNdbQueueFilter' => true,'xModel' => 'queueFilter','@change' => 'setQueueFilter($event.target.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter queue activity','data-ndb-queue-filter' => true,'x-model' => 'queueFilter','@change' => 'setQueueFilter($event.target.value)']); ?>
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
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('list', null, ['data-ndb-queue-list' => true]); ?> 
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $queueItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'queue-activity-'.e($item['execution']).''; ?>wire:key="queue-activity-<?php echo e($item['execution']); ?>"
                            data-ndb-queue-item="<?php echo e($item['execution']); ?>"
                            data-ndb-queue-execution="<?php echo e($item['execution']); ?>"
                            data-ndb-queue-status="<?php echo e($item['status']); ?>"
                            data-ndb-queue-group="<?php echo e($item['status_group']); ?>"
                            aria-controls="newdebugbar-queue-detail"
                            @click="selectQueueActivity(<?php echo e($item['execution']); ?>)"
                            :aria-pressed="queueSelected === <?php echo e($item['execution']); ?>"
                            :class="queueSelected === <?php echo e($item['execution']); ?>

                                ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
                                : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
                            class="ndb:grid ndb:h-auto ndb:min-h-0 ndb:w-full ndb:min-w-0 ndb:grid-cols-[4.75rem_minmax(0,1fr)_4.5rem] ndb:items-center ndb:gap-x-2 ndb:border-l-0 ndb:bg-transparent ndb:px-3 ndb:py-2.5 ndb:text-left ndb:text-xs ndb:text-zinc-950 ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-white"
                        >
                            <span class="ndb:row-span-2 ndb:inline-flex ndb:w-fit ndb:rounded-md ndb:px-2 ndb:py-1 ndb:text-xs ndb:font-bold <?php echo e($statusClasses[$item['status']] ?? 'ndb:bg-zinc-100 ndb:text-zinc-600 ndb:dark:bg-zinc-900 ndb:dark:text-zinc-300'); ?>">
                                <?php echo e($item['status_label']); ?>

                            </span>
                            <span
                                class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-bold"
                                title="<?php echo e($item['job']); ?>"
                            ><?php echo e($item['job_label']); ?></span>
                            <span class="ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                <?php echo e($item['kind'] === 'queued' ? $item['delay_label'] : $item['duration_label']); ?>

                            </span>
                            <span class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                <?php echo e($item['connection']); ?>, <?php echo e($item['queue']); ?>

                            </span>
                            <span class="ndb:text-right ndb:text-xs ndb:text-zinc-400"><?php echo e($item['attempt'] === null ? '' : 'Attempt '.$item['attempt']); ?></span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('empty', null, ['x-show.important' => 'visibleQueueCount === 0']); ?> 
                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No queue activity matches these controls.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No queue activity matches these controls.']); ?>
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

            <?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'queueDetailOpen','detailRef' => 'queueDetail','detailLabel' => 'Selected queue activity details','backLabel' => 'Queue','closeAction' => 'closeQueueDetail()','id' => 'newdebugbar-queue-detail','dataNdbQueueDetail' => true,'class' => 'ndb:border-x-0 ndb:bg-transparent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'queueDetailOpen','detail-ref' => 'queueDetail','detail-label' => 'Selected queue activity details','back-label' => 'Queue','close-action' => 'closeQueueDetail()','id' => 'newdebugbar-queue-detail','data-ndb-queue-detail' => true,'class' => 'ndb:border-x-0 ndb:bg-transparent']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('back', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbQueueBack' => true,'@click' => 'closeQueueDetail()','label' => 'Queue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-queue-back' => true,'@click' => 'closeQueueDetail()','label' => 'Queue']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal12f0140d5c3064a6e97e1acc82652985)): ?>
<?php $attributes = $__attributesOriginal12f0140d5c3064a6e97e1acc82652985; ?>
<?php unset($__attributesOriginal12f0140d5c3064a6e97e1acc82652985); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal12f0140d5c3064a6e97e1acc82652985)): ?>
<?php $component = $__componentOriginal12f0140d5c3064a6e97e1acc82652985; ?>
<?php unset($__componentOriginal12f0140d5c3064a6e97e1acc82652985); ?>
<?php endif; ?>
                 <?php $__env->endSlot(); ?>

                <template x-if="selectedQueueActivity">
                    <div class="ndb:flex ndb:flex-col">
                        <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['dataNdbQueueDetailHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-queue-detail-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('title', null, []); ?> 
                                <h3
                                    class="ndb:min-w-0 ndb:break-all ndb:font-mono ndb:text-sm ndb:font-bold"
                                    x-text="selectedQueueActivity.job"
                                ></h3>
                             <?php $__env->endSlot(); ?>
                             <?php $__env->slot('aside', null, []); ?> 
                                <div class="ndb:flex ndb:flex-wrap ndb:items-center ndb:gap-2">
                                    <span
                                        data-ndb-queue-detail-status
                                        class="ndb:inline-flex ndb:justify-self-end ndb:rounded-md ndb:px-2 ndb:py-1 ndb:text-xs ndb:font-bold"
                                        :class="{
                                            'ndb:bg-red-100 ndb:text-red-700 ndb:dark:bg-red-950 ndb:dark:text-red-300':
                                                selectedQueueActivity.status === 'failed',
                                            'ndb:bg-amber-100 ndb:text-amber-700 ndb:dark:bg-amber-950 ndb:dark:text-amber-300':
                                                ['delayed', 'waiting'].includes(selectedQueueActivity.status),
                                            'ndb:bg-indigo-100 ndb:text-indigo-700 ndb:dark:bg-indigo-950 ndb:dark:text-indigo-300':
                                                selectedQueueActivity.status === 'processing',
                                            'ndb:bg-sky-100 ndb:text-sky-700 ndb:dark:bg-sky-950 ndb:dark:text-sky-300':
                                                selectedQueueActivity.status === 'queued',
                                            'ndb:bg-emerald-100 ndb:text-emerald-700 ndb:dark:bg-emerald-950 ndb:dark:text-emerald-300':
                                                ['sent', 'completed'].includes(selectedQueueActivity.status),
                                        }"
                                        x-text="selectedQueueActivity.status_label"
                                    ></span>
                                    <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'external-link','dataNdbQueueProfileLink' => true,'xShow.important' => 'selectedQueueActivity.related_profile_id','@click' => '
                                            inspector.openRelatedProfile(
                                                selectedQueueActivity.related_profile_id,
                                                selectedQueueActivity.related_inspector,
                                            )
                                        ','class' => 'ndb:h-8 ndb:min-h-0 ndb:bg-transparent ndb:px-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'external-link','data-ndb-queue-profile-link' => true,'x-show.important' => 'selectedQueueActivity.related_profile_id','@click' => '
                                            inspector.openRelatedProfile(
                                                selectedQueueActivity.related_profile_id,
                                                selectedQueueActivity.related_inspector,
                                            )
                                        ','class' => 'ndb:h-8 ndb:min-h-0 ndb:bg-transparent ndb:px-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<span x-text="selectedQueueActivity.related_label"></span
                                    > <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $attributes = $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $component = $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
                                </div>
                             <?php $__env->endSlot(); ?>
                             <?php $__env->slot('metadata', null, []); ?> 
                                <div>
                                    <dt class="ndb:text-zinc-400">Connection</dt>
                                    <dd class="ndb:font-semibold" x-text="selectedQueueActivity.connection"></dd>
                                </div>
                                <div>
                                    <dt class="ndb:text-zinc-400">Queue</dt>
                                    <dd class="ndb:font-semibold" x-text="selectedQueueActivity.queue"></dd>
                                </div>
                                <div>
                                    <dt class="ndb:text-zinc-400">Captured at</dt>
                                    <dd
                                        class="ndb:font-semibold ndb:tabular-nums"
                                        x-text="selectedQueueActivity.at_label"
                                    ></dd>
                                </div>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $attributes = $__attributesOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__attributesOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $component = $__componentOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__componentOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>

                        <div data-ndb-queue-detail-content class="ndb:space-y-3 ndb:p-3 ndb:sm:space-y-4 ndb:sm:p-4">
                            <p
                                class="ndb:text-xs ndb:leading-5 ndb:text-zinc-600 ndb:dark:text-zinc-300"
                                x-text="selectedQueueActivity.status_description"
                            ></p>

                            <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['columns' => '4','dataNdbQueueFacts' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['columns' => '4','data-ndb-queue-facts' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Job ID']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Job ID']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['x-text' => 'selectedQueueActivity.job_id ?? \'—\'']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $attributes = $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $component = $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Duration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Duration']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['class' => 'ndb:tabular-nums','x-text' => 'selectedQueueActivity.duration_label']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $attributes = $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $component = $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Delay']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Delay']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['class' => 'ndb:tabular-nums','x-text' => 'selectedQueueActivity.delay_label']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $attributes = $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $component = $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Attempt']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Attempt']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['class' => 'ndb:tabular-nums','x-text' => 'selectedQueueActivity.attempt ?? \'—\'']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $attributes = $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $component = $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala997676f7d8942d186bc06b3f0cf4c61)): ?>
<?php $attributes = $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61; ?>
<?php unset($__attributesOriginala997676f7d8942d186bc06b3f0cf4c61); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala997676f7d8942d186bc06b3f0cf4c61)): ?>
<?php $component = $__componentOriginala997676f7d8942d186bc06b3f0cf4c61; ?>
<?php unset($__componentOriginala997676f7d8942d186bc06b3f0cf4c61); ?>
<?php endif; ?>

                            <dl
                                data-ndb-queue-communication
                                x-show.important="selectedQueueActivity.communication_type"
                                class="ndb:divide-y ndb:divide-zinc-200/90 ndb:bg-transparent ndb:dark:divide-zinc-800"
                            >
                                <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Type']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['x-text' => 'selectedQueueActivity.communication_label']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $attributes = $__attributesOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $component = $__componentOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__componentOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
                                <template x-if="selectedQueueActivity.display_channels.length">
                                    <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Channels']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Channels']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['x-text' => 'selectedQueueActivity.display_channels.join(\', \')']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $attributes = $__attributesOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $component = $__componentOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__componentOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
                                </template>
                                <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Targets']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Targets']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['x-text' => '
                                            selectedQueueActivity.recipient_count ||
                                            selectedQueueActivity.notifiable_count ||
                                            \'—\'
                                        ']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $attributes = $__attributesOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $component = $__componentOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__componentOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Source']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Source']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php $__env->slot('value', null, ['class' => 'ndb:break-all ndb:font-mono','x-text' => 'selectedQueueActivity.communication_class ?? selectedQueueActivity.job']); ?>  <?php $__env->endSlot(); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $attributes = $__attributesOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $component = $__componentOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__componentOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
                            </dl>

                            <section
                                x-show.important="selectedQueueActivity.exception_class"
                                class="ndb:rounded-lg ndb:border ndb:border-red-200 ndb:bg-red-50/55 ndb:p-3 ndb:dark:border-red-950 ndb:dark:bg-red-950/20"
                            >
                                <p class="ndb:text-xs ndb:font-bold ndb:text-red-700 ndb:dark:text-red-300">
                                    Worker exception
                                </p>
                                <p
                                    class="ndb:mt-1 ndb:break-all ndb:font-mono ndb:text-xs ndb:text-red-700 ndb:dark:text-red-300"
                                    x-text="selectedQueueActivity.exception_class"
                                ></p>
                                <p
                                    class="ndb:mt-1 ndb:text-xs ndb:leading-5 ndb:text-red-700/80 ndb:dark:text-red-300/80"
                                    x-text="
                                        selectedQueueActivity.will_retry && selectedQueueActivity.attempts.length > 0
                                            ? 'Laravel can retry this job. Check the retained worker attempts below.'
                                            : selectedQueueActivity.will_retry
                                              ? 'Laravel can retry this job. No worker attempt has been retained yet.'
                                              : 'Open the linked worker profile to inspect the failure in context.'
                                    "
                                ></p>
                            </section>

                            <p
                                data-ndb-queue-after-response
                                x-show.important="selectedQueueActivity.lifecycle === 'after_response'"
                                class="ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400"
                            >
                                This job ran after Laravel sent the response<span
                                    x-show.important="selectedQueueActivity.after_response_label"
                                >
                                    at
                                    <span
                                        class="ndb:tabular-nums"
                                        x-text="selectedQueueActivity.after_response_label"
                                    ></span></span
                                >, so its time is not part of the response time.
                            </p>
                        </div>

                        <?php echo $__env->make('newdebugbar::livewire.inspectors.queue.attempts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </template>

                <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['label' => 'Choose a job to inspect its queue evidence.','xShow.important' => '! selectedQueueActivity']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Choose a job to inspect its queue evidence.','x-show.important' => '! selectedQueueActivity']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66)): ?>
<?php $attributes = $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66; ?>
<?php unset($__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b918a20b7e098fa34b3259bb0c91b66)): ?>
<?php $component = $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66; ?>
<?php unset($__componentOriginal5b918a20b7e098fa34b3259bb0c91b66); ?>
<?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc)): ?>
<?php $attributes = $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc; ?>
<?php unset($__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc)): ?>
<?php $component = $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc; ?>
<?php unset($__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No queue activity was captured.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No queue activity was captured.']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\queue.blade.php ENDPATH**/ ?>