
<?php
    $viewGroups = array_values(array_map(static function (array $group): array {
        $group['items'] = array_values(array_map(
            static fn (array $view): array => \Illuminate\Support\Arr::except($view, ['data']),
            $group['items'] ?? [],
        ));

        return $group;
    }, $inspector['payload']['groups'] ?? []));
    $viewSummary = $inspector['summary'];
    $viewRenderCount = (int) ($viewSummary['count'] ?? array_sum(array_column($viewGroups, 'count')));
    $viewApplicationCount = (int) ($viewSummary['application_count'] ?? $viewRenderCount);
    $viewFrameworkCount = (int) ($viewSummary['framework_count'] ?? 0);
    $viewApplicationViews = (int) ($viewSummary['application_views'] ?? count($viewGroups));
    $viewDefaultGroupCount = $viewApplicationViews > 0 ? $viewApplicationViews : count($viewGroups);
    $viewDefaultRenderCount = $viewApplicationViews > 0 ? $viewApplicationCount : $viewRenderCount;
?>

<div
    data-ndb-views
    x-init="refresh()"
    class="ndb:text-zinc-950 ndb:dark:text-white ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col"
>
    <script type="application/json" data-ndb-view-payload>
        <?php echo e(base64_encode(\Illuminate\Support\Js::encode($viewGroups))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewGroups !== []): ?>
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbViewWorkspace' => true,'class' => 'ndb:border-l-0 ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-view-workspace' => true,'class' => 'ndb:border-l-0 ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'viewDetailOpen','listRef' => 'viewGroups','dataNdbViewListPanel' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'viewDetailOpen','list-ref' => 'viewGroups','data-ndb-view-list-panel' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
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

                         <?php $__env->slot('leading', null, []); ?> 
                            <p
                                data-ndb-view-summary
                                aria-live="polite"
                                aria-atomic="true"
                                class="ndb:flex ndb:min-w-0 ndb:flex-col ndb:items-start ndb:text-xs ndb:text-zinc-700 ndb:dark:text-zinc-200"
                            >
                                <strong class="ndb:font-bold">
                                    <span
                                        data-ndb-view-visible-count
                                        x-text="visibleViewCount"
                                    ><?php echo e(number_format($viewDefaultGroupCount)); ?></span>
                                    <span x-text="visibleViewCount === 1 ? 'view' : 'views'"><?php echo e(\Illuminate\Support\Str::plural('view', $viewDefaultGroupCount)); ?></span>
                                </strong>
                                <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                    <span
                                        data-ndb-view-visible-render-count
                                        x-text="visibleViewRenderCount"
                                    ><?php echo e(number_format($viewDefaultRenderCount)); ?></span>
                                    <span x-text="visibleViewRenderCount === 1 ? 'render' : 'renders'"><?php echo e(\Illuminate\Support\Str::plural('render', $viewDefaultRenderCount)); ?></span>
                                    shown
                                </span>
                            </p>
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('search', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search views','placeholder' => 'Search views or sources','dataNdbViewSearch' => true,'xModel' => 'viewSearch','@input.debounce.100ms' => 'applyViewFilters()','class' => 'ndb:py-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search views','placeholder' => 'Search views or sources','data-ndb-view-search' => true,'x-model' => 'viewSearch','@input.debounce.100ms' => 'applyViewFilters()','class' => 'ndb:py-0']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter views by origin','dataNdbViewFilter' => true,'xModel' => 'viewFilter','@change' => 'setViewFilter($event.target.value)','class' => 'ndb:py-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter views by origin','data-ndb-view-filter' => true,'x-model' => 'viewFilter','@change' => 'setViewFilter($event.target.value)','class' => 'ndb:py-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <option value="application">
                                    Application (<?php echo e(number_format($viewApplicationCount)); ?>)
                                </option>
                                <option value="all">All (<?php echo e(number_format($viewRenderCount)); ?>)</option>
                                <option value="framework">Framework (<?php echo e(number_format($viewFrameworkCount)); ?>)</option>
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

                 <?php $__env->slot('list', null, ['data-ndb-view-list' => true,'aria-label' => 'Rendered views','class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?> 
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $viewGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            data-ndb-view-group="<?php echo e($group['id']); ?>"
                            data-ndb-view-origin="<?php echo e($group['origin']); ?>"
                            data-ndb-view-search-value="<?php echo e($group['search']); ?>"
                            data-ndb-view-count="<?php echo e($group['count']); ?>"
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'view-group-'.e($group['id']).''; ?>wire:key="view-group-<?php echo e($group['id']); ?>"
                            @click="
                                selectViewGroup(<?php echo e(\Illuminate\Support\Js::from($group['id'])); ?>);
                                loadSelectedViewData($wire);
                            "
                            :aria-pressed="viewSelected === <?php echo e(\Illuminate\Support\Js::from($group['id'])); ?>"
                            :class="viewSelected === <?php echo e(\Illuminate\Support\Js::from($group['id'])); ?>

                                ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
                                : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
                            class="ndb:grid ndb:h-auto ndb:w-full ndb:min-w-0 ndb:grid-cols-[minmax(0,1fr)_auto] ndb:items-center ndb:gap-x-3 ndb:border-l-0 ndb:bg-transparent ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:sm:py-3"
                        >
                            <span
                                data-ndb-view-list-name
                                class="ndb:min-w-0 ndb:truncate ndb:font-sans ndb:text-xs ndb:font-bold ndb:text-zinc-900 ndb:dark:text-zinc-100"
                            ><?php echo e($group['display_name']); ?></span>
                            <span class="ndb:text-right ndb:text-xs ndb:font-bold ndb:tabular-nums">
                                <?php echo e(number_format($group['count'])); ?>

                            </span>
                            <span class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-medium ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                <?php echo e($group['origin'] === 'application' ? 'Application' : 'Framework'); ?>

                            </span>
                            <span class="ndb:text-right ndb:text-xs ndb:font-medium ndb:text-zinc-400">
                                <?php echo e(\Illuminate\Support\Str::plural('render', $group['count'])); ?>

                            </span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <div x-show.important="visibleViewCount === 0" class="ndb:p-3">
                        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No views match this origin and search.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No views match this origin and search.']); ?>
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
                    </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'viewDetailOpen','detailRef' => 'viewDetail','detailLabel' => 'Selected view details','backLabel' => 'Views','closeAction' => 'closeViewDetail()','id' => 'newdebugbar-view-detail','dataNdbViewDetailPane' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'viewDetailOpen','detail-ref' => 'viewDetail','detail-label' => 'Selected view details','back-label' => 'Views','close-action' => 'closeViewDetail()','id' => 'newdebugbar-view-detail','data-ndb-view-detail-pane' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('back', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbViewDetailBack' => true,'@click' => 'closeViewDetail()','label' => 'Views','class' => 'ndb:bg-transparent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-view-detail-back' => true,'@click' => 'closeViewDetail()','label' => 'Views','class' => 'ndb:bg-transparent']); ?>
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

                <template x-if="selectedViewGroup">
                    <div
                        data-ndb-view-detail
                        class="ndb:flex ndb:min-h-0 ndb:flex-col ndb:border-l-0 ndb:bg-transparent ndb:p-0"
                    >
                        <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['layout' => 'wrap','dataNdbViewDetailHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['layout' => 'wrap','data-ndb-view-detail-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('title', null, ['class' => 'ndb:min-w-0']); ?> 
                                <h3
                                    data-ndb-view-detail-name
                                    class="ndb:min-w-0 ndb:break-words ndb:font-sans ndb:text-sm ndb:font-bold ndb:leading-5 ndb:text-zinc-950 ndb:dark:text-white"
                                    x-text="selectedViewGroup.display_name"
                                ></h3>
                             <?php $__env->endSlot(); ?>

                             <?php $__env->slot('aside', null, []); ?> 
                                <template x-if="selectedViewGroup.items.length > 1">
                                    <?php if (isset($component)) { $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Select rendered view instance','dataNdbViewRenderSelect' => true,':value' => 'viewRenderOrder','@change' => '
                                            selectViewRender(Number($event.target.value));
                                            loadSelectedViewData($wire);
                                        ','class' => 'ndb:w-32']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Select rendered view instance','data-ndb-view-render-select' => true,':value' => 'viewRenderOrder','@change' => '
                                            selectViewRender(Number($event.target.value));
                                            loadSelectedViewData($wire);
                                        ','class' => 'ndb:w-32']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <template x-for="view in selectedViewGroup.items" :key="view.render_order">
                                            <option
                                                :value="view.render_order"
                                                x-text="`Render #${view.render_order}`"
                                            ></option>
                                        </template>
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
                                </template>
                             <?php $__env->endSlot(); ?>

                             <?php $__env->slot('metadata', null, ['data-ndb-view-detail-metadata' => true,'class' => 'ndb:gap-x-3 ndb:gap-y-2 ndb:sm:gap-x-6']); ?> 
                                <div class="ndb:min-w-0">
                                    <dt class="ndb:text-zinc-400">Origin</dt>
                                    <dd
                                        class="ndb:font-semibold"
                                        x-text="
                                            selectedViewGroup.origin === 'application' ? 'Application' : 'Framework'
                                        "
                                    ></dd>
                                </div>
                                <div class="ndb:min-w-0">
                                    <dt class="ndb:text-zinc-400">Passed values</dt>
                                    <dd
                                        class="ndb:font-semibold ndb:tabular-nums"
                                        x-text="selectedViewRender.data_key_count"
                                    ></dd>
                                </div>
                                <template x-if="selectedViewRender.composer_count > 0">
                                    <div class="ndb:min-w-0" data-ndb-view-composer-count>
                                        <dt class="ndb:text-zinc-400">Composers</dt>
                                        <dd
                                            class="ndb:font-semibold ndb:tabular-nums"
                                            x-text="selectedViewRender.composer_count"
                                        ></dd>
                                    </div>
                                </template>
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

                        <section
                            data-ndb-view-detail-content
                            class="ndb:space-y-3 ndb:border-l-0 ndb:bg-transparent ndb:p-3 ndb:sm:space-y-4 ndb:sm:p-4"
                        >
                            <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Render source','xShow.important' => 'selectedViewRender.source_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Render source','x-show.important' => 'selectedViewRender.source_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('value', null, []); ?> 
                                    <template x-if="selectedViewRender.source_label">
                                        <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copyExpression' => 'selectedViewRender.source_label',':title' => 'selectedViewRender.source_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy-expression' => 'selectedViewRender.source_label',':title' => 'selectedViewRender.source_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                             <?php $__env->slot('value', null, ['x-text' => 'selectedViewRender.source_label']); ?>  <?php $__env->endSlot(); ?>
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
                                    </template>
                                 <?php $__env->endSlot(); ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3a6837018e77aafb3e34cdc7f346f709)): ?>
<?php $attributes = $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709; ?>
<?php unset($__attributesOriginal3a6837018e77aafb3e34cdc7f346f709); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3a6837018e77aafb3e34cdc7f346f709)): ?>
<?php $component = $__componentOriginal3a6837018e77aafb3e34cdc7f346f709; ?>
<?php unset($__componentOriginal3a6837018e77aafb3e34cdc7f346f709); ?>
<?php endif; ?>

                            <template x-if="selectedViewRender.composers.length > 0">
                                <div data-ndb-view-composers>
                                    <h4 class="ndb:text-xs ndb:font-bold">View composers</h4>
                                    <ul class="ndb:mt-2 ndb:divide-y ndb:divide-zinc-200/80 ndb:border-y ndb:border-zinc-200/80 ndb:dark:divide-zinc-800 ndb:dark:border-zinc-800">
                                        <template
                                            x-for="composer in selectedViewRender.composers"
                                            :key="`${composer.name}:${composer.source_label ?? ''}`"
                                        >
                                            <li class="ndb:min-w-0 ndb:py-2.5">
                                                <p
                                                    class="ndb:break-words ndb:text-xs ndb:font-semibold"
                                                    x-text="composer.name"
                                                ></p>
                                                <template x-if="composer.source_label">
                                                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copyExpression' => 'composer.source_label',':title' => 'composer.source_label','class' => 'ndb:mt-0.5 ndb:text-zinc-500 ndb:dark:text-zinc-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy-expression' => 'composer.source_label',':title' => 'composer.source_label','class' => 'ndb:mt-0.5 ndb:text-zinc-500 ndb:dark:text-zinc-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                                         <?php $__env->slot('value', null, ['x-text' => 'composer.source_label']); ?>  <?php $__env->endSlot(); ?>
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
                                                </template>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>

                            <div
                                data-ndb-view-data-panel
                                class="ndb:min-h-0 ndb:border-t ndb:border-l-0 ndb:border-zinc-200/90 ndb:bg-transparent ndb:px-0 ndb:pt-3 ndb:pb-0 ndb:sm:pt-4 ndb:dark:border-zinc-800"
                            >
                                <h4 class="ndb:mb-2 ndb:text-xs ndb:font-bold">Passed data</h4>

                                <div
                                    x-show.important="viewDataLoading"
                                    data-ndb-view-data-loading
                                    class="ndb:flex ndb:items-center ndb:gap-2 ndb:py-3 ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                >
                                    <span class="ndb:size-1.5 ndb:rounded-full ndb:bg-indigo-500"></span>
                                    Loading render data…
                                </div>

                                <template x-if="viewDataLoaded && ! viewDataIsEmpty">
                                    <?php if (isset($component)) { $__componentOriginalaeed08cb527b9a3c3572468fd59ec861 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.code-block','data' => ['language' => 'json','tabindex' => '0','dataNdbViewData' => true,'class' => 'ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::code-block'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => 'json','tabindex' => '0','data-ndb-view-data' => true,'class' => 'ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                         <?php $__env->slot('value', null, ['x-text' => 'formattedViewData']); ?>  <?php $__env->endSlot(); ?>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $attributes = $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $component = $__componentOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
                                </template>

                                <template x-if="viewDataLoaded && viewDataIsEmpty">
                                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No data was passed directly to this render.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No data was passed directly to this render.']); ?>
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
                                </template>

                                <template x-if="viewDataError">
                                    <div class="ndb:flex ndb:flex-wrap ndb:items-center ndb:justify-between ndb:gap-3">
                                        <p class="ndb:text-xs ndb:font-semibold ndb:text-amber-700 ndb:dark:text-amber-300">
                                            Render data could not be loaded.
                                        </p>
                                        <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'activity','dataNdbViewDataRetry' => true,'@click' => 'loadSelectedViewData($wire, true)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'activity','data-ndb-view-data-retry' => true,'@click' => 'loadSelectedViewData($wire, true)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            Retry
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
                                    </div>
                                </template>
                            </div>
                        </section>
                    </div>
                </template>

                <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['dataNdbViewDetailEmpty' => true,'label' => 'Select a view to inspect its renders, data, and source.','xShow.important' => 'viewSelected === null','class' => 'ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-view-detail-empty' => true,'label' => 'Select a view to inspect its renders, data, and source.','x-show.important' => 'viewSelected === null','class' => 'ndb:flex-1']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No views were captured for this request.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No views were captured for this request.']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\views.blade.php ENDPATH**/ ?>