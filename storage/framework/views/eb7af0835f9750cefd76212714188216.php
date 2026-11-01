<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'exception',
    'index',
    'profileActionLabel' => 'Open request',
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
    'exception',
    'index',
    'profileActionLabel' => 'Open request',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $applicationFrames = array_values($exception['frames']['application'] ?? []);
    $vendorFrames = array_values($exception['frames']['vendor'] ?? []);
    $causes = array_values(array_filter($exception['causes'] ?? [], 'is_array'));
    $detailTabs = ['source' => 'Source', 'stack' => 'Stack'];

    if ($causes !== []) {
        $detailTabs['causes'] = 'Causes';
    }

    $sourceLines = array_values($exception['source']['lines'] ?? []);
    $lineNumberWidth = $sourceLines === []
        ? 0
        : max(array_map(fn (array $line): int => strlen((string) $line['number']), $sourceLines));
    $sourceText = $sourceLines === []
        ? null
        : implode("\n", array_map(
            fn (array $line): string => sprintf(
                '%s%s %s',
                str_repeat("\u{2007}", max(0, $lineNumberWidth - strlen((string) $line['number']))).$line['number'],
                $line['focus'] ? '>' : ' ',
                $line['code'],
            ),
            $sourceLines,
        ));
?>

<article data-ndb-exception-detail="<?php echo e($index); ?>" x-data="{ exceptionDetailTab: 'source' }">
    <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('title', null, []); ?> 
            <div data-ndb-exception-header-copy class="ndb:min-w-0">
                <h3 class="ndb:min-w-0 ndb:text-sm ndb:font-bold">
                    <code class="ndb:block ndb:break-words ndb:font-mono"><?php echo e($exception['class']); ?></code>
                </h3>
                <p class="ndb:mt-1 ndb:text-xs ndb:font-semibold ndb:leading-5">
                    <?php echo e($exception['message'] ?: 'No exception message was captured.'); ?>

                </p>
            </div>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('aside', null, []); ?> 
            <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbCopyExceptionCallsite' => ''.e($index).'','copy' => $exception['file'].':'.$exception['line'],'ariaLabel' => 'Copy exception source']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-copy-exception-callsite' => ''.e($index).'','copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($exception['file'].':'.$exception['line']),'aria-label' => 'Copy exception source']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php echo e($exception['file']); ?>:<?php echo e($exception['line']); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-tabs','data' => ['label' => 'Exception detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Exception detail']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $detailTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbExceptionDetailTab' => ''.e($tab).'','@click' => 'exceptionDetailTab = \''.e($tab).'\'',':ariaPressed' => 'exceptionDetailTab === \''.e($tab).'\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-exception-detail-tab' => ''.e($tab).'','@click' => 'exceptionDetailTab = \''.e($tab).'\'',':aria-pressed' => 'exceptionDetailTab === \''.e($tab).'\'']); ?>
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

         <?php $__env->slot('aside', null, []); ?> 
            <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'external-link','dataNdbExceptionContextAction' => true,'@click' => 'inspector.navigateToInspector(\'request\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'external-link','data-ndb-exception-context-action' => true,'@click' => 'inspector.navigateToInspector(\'request\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php echo e($profileActionLabel); ?>

             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $attributes = $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $component = $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
         <?php $__env->endSlot(); ?>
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

    <template x-if="exceptionDetailTab === 'source'">
        <section data-ndb-exception-detail-panel="source">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sourceText !== null): ?>
                <?php if (isset($component)) { $__componentOriginalaeed08cb527b9a3c3572468fd59ec861 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.code-block','data' => ['language' => 'php','class' => 'ndb:rounded-none ndb:border-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::code-block'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => 'php','class' => 'ndb:rounded-none ndb:border-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($sourceText); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $attributes = $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $component = $__componentOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No source context was captured for this exception.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No source context was captured for this exception.']); ?>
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
        </section>
    </template>

    <template x-if="exceptionDetailTab === 'stack'">
        <section data-ndb-exception-detail-panel="stack" class="ndb:p-3 ndb:sm:p-4">
            <?php if (isset($component)) { $__componentOriginalf04133c358fae97232ac0fe84d2922bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf04133c358fae97232ac0fe84d2922bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-stack','data' => ['frames' => \Illuminate\Support\Js::from($applicationFrames),'emptyLabel' => 'No application frames were captured.','class' => 'ndb:mt-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-stack'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\Illuminate\Support\Js::from($applicationFrames)),'empty-label' => 'No application frames were captured.','class' => 'ndb:mt-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $attributes = $__attributesOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $component = $__componentOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__componentOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>

            <details class="ndb:group ndb:mt-4 ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:mt-5 ndb:dark:border-zinc-800">
                <summary class="ndb:flex ndb:cursor-pointer ndb:list-none ndb:items-center ndb:justify-between ndb:gap-3 ndb:text-xs ndb:font-bold ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500">
                    <span>Vendor stack</span>
                    <span class="ndb:text-xs ndb:font-medium ndb:tabular-nums ndb:text-zinc-400">
                        <?php echo e(number_format(count($vendorFrames))); ?> <?php echo e(\Illuminate\Support\Str::plural('frame', count($vendorFrames))); ?>

                    </span>
                </summary>
                <?php if (isset($component)) { $__componentOriginalf04133c358fae97232ac0fe84d2922bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf04133c358fae97232ac0fe84d2922bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-stack','data' => ['frames' => \Illuminate\Support\Js::from($vendorFrames),'showHeading' => false,'emptyLabel' => 'No vendor frames were captured.','class' => 'ndb:mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-stack'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\Illuminate\Support\Js::from($vendorFrames)),'show-heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'empty-label' => 'No vendor frames were captured.','class' => 'ndb:mt-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $attributes = $__attributesOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $component = $__componentOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__componentOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>
            </details>
        </section>
    </template>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($causes !== []): ?>
        <template x-if="exceptionDetailTab === 'causes'">
            <section data-ndb-exception-detail-panel="causes" class="ndb:p-3 ndb:sm:p-4">
                <div class="ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $causes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $causeIndex => $cause): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article
                            data-ndb-exception-cause="<?php echo e($causeIndex); ?>"
                            class="ndb:border-l-0 ndb:bg-transparent ndb:px-0 ndb:py-3 ndb:first:pt-0 ndb:last:pb-0"
                        >
                            <div class="ndb:flex ndb:min-w-0 ndb:flex-wrap ndb:items-center ndb:justify-between ndb:gap-2">
                                <p class="ndb:text-xs ndb:font-bold ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                    Cause <?php echo e($causeIndex + 1); ?>

                                </p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($cause['file'], $cause['line'])): ?>
                                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copy' => $cause['file'].':'.$cause['line'],'ariaLabel' => 'Copy cause source']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cause['file'].':'.$cause['line']),'aria-label' => 'Copy cause source']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <?php echo e($cause['file']); ?>:<?php echo e($cause['line']); ?>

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
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <code class="ndb:mt-2 ndb:block ndb:min-w-0 ndb:break-words ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:font-semibold ndb:text-zinc-900 ndb:dark:text-zinc-100">
                                <?php echo e($cause['class'] ?? 'Throwable'); ?>

                            </code>
                            <p class="ndb:mt-1 ndb:break-words ndb:text-xs ndb:font-medium ndb:leading-5 ndb:text-zinc-700 ndb:[overflow-wrap:anywhere] ndb:dark:text-zinc-200">
                                <?php echo e(filled($cause['message'] ?? null) ? $cause['message'] : 'No exception message was captured.'); ?>

                            </p>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($exception['chain_truncated'] ?? false): ?>
                    <p class="ndb:mt-3 ndb:text-xs ndb:font-semibold ndb:text-amber-700 ndb:sm:mt-4 ndb:dark:text-amber-300">
                        More causes exist, but only the first five were retained.
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>
        </template>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</article>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\exception-detail.blade.php ENDPATH**/ ?>