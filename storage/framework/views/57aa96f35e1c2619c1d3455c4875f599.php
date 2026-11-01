
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['group']));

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

foreach (array_filter((['group']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $retrievalCount = (int) ($group['load_count'] ?? 0);
    $changeCount = (int) ($group['change_count'] ?? 0);
    $recordCount = (int) ($group['record_count'] ?? 0);
    $unidentifiedCount = (int) ($group['unidentified_load_count'] ?? 0);
    $sourceCount = (int) ($group['source_count'] ?? 0);
    $writeOperations = is_array($group['change_operations'] ?? null) ? $group['change_operations'] : [];
    $hiddenWriteCount = (int) ($group['hidden_change_operation_count'] ?? 0);
    $connection = is_string($group['connection'] ?? null) && $group['connection'] !== '' ? $group['connection'] : '—';
    $table = is_string($group['table'] ?? null) && $group['table'] !== '' ? $group['table'] : '—';
    $plural = static fn (string $word, int $count): string => \Illuminate\Support\Str::plural($word, $count);
    $formatEvent = static fn (string $event): string => match ($event) {
        'forceDeleted' => 'Force deleted',
        default => \Illuminate\Support\Str::headline($event),
    };
    $sourceLocation = static function (mixed $callsite): ?string {
        if (! is_array($callsite) || ! is_string($callsite['file'] ?? null) || $callsite['file'] === '') {
            return null;
        }

        $line = is_numeric($callsite['line'] ?? null) && (int) $callsite['line'] > 0
            ? (int) $callsite['line']
            : null;

        return $callsite['file'].($line === null ? '' : ':'.$line);
    };
    $sourceTitle = static function (mixed $callsite) use ($sourceLocation): string {
        $exact = $sourceLocation($callsite);

        if ($exact === null) {
            return 'Source unavailable';
        }

        if (($callsite['kind'] ?? null) === 'compiled_view' && is_string($callsite['template_file'] ?? null)) {
            return 'Blade '.$callsite['template_file'].', compiled '.$exact;
        }

        return $exact;
    };
    $sourceShortLabel = static function (mixed $callsite): string {
        if (! is_array($callsite) || ! is_string($callsite['file'] ?? null) || $callsite['file'] === '') {
            return '—';
        }

        if (($callsite['kind'] ?? null) === 'compiled_view' && is_string($callsite['template_file'] ?? null)) {
            return basename(str_replace('\\', '/', $callsite['template_file']));
        }

        $line = is_numeric($callsite['line'] ?? null) && (int) $callsite['line'] > 0
            ? (int) $callsite['line']
            : null;

        return basename(str_replace('\\', '/', $callsite['file'])).($line === null ? '' : ':'.$line);
    };
    $sourceCopy = static function (mixed $callsite) use ($sourceLocation): ?string {
        if (! is_array($callsite)) {
            return null;
        }

        if (($callsite['kind'] ?? null) === 'compiled_view' && is_string($callsite['template_file'] ?? null)) {
            return $callsite['template_file'];
        }

        return $sourceLocation($callsite);
    };
    $formatActivity = static function (int $retrievals, int $changes) use ($plural): string {
        $parts = [];

        if ($retrievals > 0) {
            $parts[] = number_format($retrievals).' '.$plural('retrieval', $retrievals);
        }

        if ($changes > 0) {
            $parts[] = number_format($changes).' '.$plural('write', $changes);
        }

        return $parts === [] ? 'No retained activity' : implode(', ', $parts);
    };
?>

<div
    data-ndb-model-detail
    class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white"
>
    <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['dataNdbModelHeader' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-model-header' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('title', null, []); ?> 
            <h3
                data-ndb-model-class
                class="ndb:min-w-0 ndb:break-all ndb:text-base ndb:font-semibold ndb:leading-6 ndb:text-zinc-950 ndb:dark:text-white"
            >
                <?php echo e($group['model']); ?>

            </h3>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('aside', null, []); ?>  <?php $__env->endSlot(); ?>
         <?php $__env->slot('metadata', null, ['class' => 'ndb:gap-x-3 ndb:gap-y-2 ndb:sm:gap-x-8']); ?> 
            <div class="ndb:min-w-0">
                <dt class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400">Connection</dt>
                <dd class="ndb:text-sm ndb:font-semibold ndb:text-zinc-700 ndb:dark:text-zinc-300">
                    <?php echo e($connection); ?>

                </dd>
            </div>
            <div class="ndb:min-w-0">
                <dt class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400">Table</dt>
                <dd class="ndb:text-sm ndb:font-semibold ndb:text-zinc-700 ndb:dark:text-zinc-300"><?php echo e($table); ?></dd>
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

    <?php if (isset($component)) { $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-tabs','data' => ['label' => 'Model detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Model detail']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['records' => 'Records', 'source' => 'Source']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbModelDetailTab' => ''.e($tab).'','@click' => 'setModelDetailTab(\''.e($tab).'\')',':ariaPressed' => 'modelDetailTab === \''.e($tab).'\'','class' => 'ndb:h-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-model-detail-tab' => ''.e($tab).'','@click' => 'setModelDetailTab(\''.e($tab).'\')',':aria-pressed' => 'modelDetailTab === \''.e($tab).'\'','class' => 'ndb:h-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php echo e($label); ?>

             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $attributes = $__attributesOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__attributesOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $component = $__componentOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__componentOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $attributes = $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $component = $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>

    <div class="ndb:p-3 ndb:sm:p-4">
        <template x-if="modelDetailTab === 'records'">
            <div
                data-ndb-model-detail-panel="records"
                class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white"
            >
                <?php echo $__env->make('newdebugbar::livewire.models.records', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('newdebugbar::livewire.models.writes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($retrievalCount === 0 && $writeOperations === []): ?>
                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No model retrievals were captured for this context.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No model retrievals were captured for this context.']); ?>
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
        </template>

        <template x-if="modelDetailTab === 'source'">
            <div
                data-ndb-model-detail-panel="source"
                class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white"
            >
                <section
                    data-ndb-model-sources
                    class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($group['sources'] ?? []) !== []): ?>
                        <div
                            data-ndb-model-source-list
                            class="ndb:border-y ndb:border-zinc-200/90 ndb:dark:border-zinc-800"
                        >
                            <div
                                data-ndb-model-source-heading
                                aria-hidden="true"
                                class="ndb:hidden ndb:grid-cols-[minmax(0,1fr)_10rem] ndb:gap-3 ndb:border-b ndb:border-zinc-200/90 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:dark:border-zinc-800 ndb:sm:grid"
                            >
                                <span>Source</span>
                                <span class="ndb:text-right">Activity</span>
                            </div>

                            <div class="ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $group['sources']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $source): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $callsite = $source['callsite'];
                                        $sourcePath = $sourceLocation($callsite);
                                        $isCompiledView = ($callsite['kind'] ?? null) === 'compiled_view';
                                        $templateFile = is_string($callsite['template_file'] ?? null) ? $callsite['template_file'] : null;
                                    ?>
                                    <article
                                        data-ndb-model-source
                                        class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:border-l-0 ndb:bg-transparent ndb:px-0 ndb:py-3 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white ndb:sm:grid-cols-[minmax(0,1fr)_10rem] ndb:sm:items-start ndb:sm:gap-3"
                                    >
                                        <div class="ndb:min-w-0">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCompiledView && $templateFile !== null): ?>
                                                <p
                                                    data-ndb-model-compiled-source
                                                    class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                                                >
                                                    Blade template
                                                </p>
                                                <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbModelSourcePath' => 'template','copy' => $templateFile,'class' => 'ndb:mt-0.5 ndb:break-all ndb:text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-model-source-path' => 'template','copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($templateFile),'class' => 'ndb:mt-0.5 ndb:break-all ndb:text-xs']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                                    <?php echo e($templateFile); ?>

                                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $attributes = $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $component = $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
                                                <p class="ndb:mt-2 ndb:text-xs ndb:text-zinc-400">Compiled location</p>
                                                <p
                                                    data-ndb-model-source-path="compiled"
                                                    class="ndb:mt-0.5 ndb:break-all ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                                >
                                                    <?php echo e($sourcePath ?? 'Source unavailable'); ?>

                                                </p>
                                            <?php else: ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sourcePath !== null): ?>
                                                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbModelSourcePath' => 'application','copy' => $sourcePath,'class' => 'ndb:break-all ndb:text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-model-source-path' => 'application','copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sourcePath),'class' => 'ndb:break-all ndb:text-xs']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                                        <?php echo e($sourcePath); ?>

                                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $attributes = $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $component = $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
                                                <?php else: ?>
                                                    <span class="ndb:text-xs ndb:text-zinc-400">Source unavailable</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <div class="ndb:sm:text-right">
                                            <p class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:sm:hidden">
                                                Activity
                                            </p>
                                            <p class="ndb:mt-0.5 ndb:text-xs ndb:text-zinc-600 ndb:dark:text-zinc-300 ndb:sm:mt-0">
                                                <?php echo e($formatActivity((int) ($source['retrieval_count'] ?? 0), (int) ($source['change_count'] ?? 0))); ?>

                                            </p>
                                        </div>
                                    </article>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int) ($group['hidden_source_count'] ?? 0) > 0): ?>
                            <p class="ndb:mt-2 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                Showing <?php echo e(number_format(count($group['sources']))); ?> of <?php echo e(number_format($sourceCount)); ?> application
                                sources.
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <div
                            data-ndb-model-source-gap
                            class="ndb:mt-3 ndb:border-l-0 ndb:border-y ndb:border-zinc-200/90 ndb:bg-transparent ndb:px-0 ndb:py-3 ndb:text-xs ndb:text-zinc-950 ndb:dark:border-zinc-800 ndb:dark:text-white"
                        >
                            <p class="ndb:text-xs ndb:font-semibold">Source unavailable</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </section>
            </div>
        </template>
    </div>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\model-group-detail.blade.php ENDPATH**/ ?>