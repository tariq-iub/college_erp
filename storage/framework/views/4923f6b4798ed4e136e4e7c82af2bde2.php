
<?php ($livewirePayload = $inspector['payload'] ?? ['components' => [], 'activity' => []]); ?>

<div data-ndb-livewire x-init="refresh()" class="ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col">
    <script type="application/json" data-ndb-livewire-payload>
        <?php echo e(base64_encode(json_encode([
                'components' => $livewirePayload['components'] ?? [],
                'activity_records' => $livewirePayload['activity_records'] ?? [],
            ], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE))); ?>

    </script>

    <div
        x-show.important="(livewireTrace.dropped?.components ?? 0) + (livewireTrace.dropped?.activity ?? 0) > 0"
        role="status"
        class="ndb:mb-3 ndb:rounded-lg ndb:border ndb:border-amber-200 ndb:bg-amber-50/60 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-amber-800 ndb:sm:mb-4 ndb:dark:border-amber-950 ndb:dark:bg-amber-950/25 ndb:dark:text-amber-300"
    >
        Capture limit reached.
        <span x-text="livewireTrace.dropped.activity"></span> activity records and
        <span x-text="livewireTrace.dropped.components"></span> component records were omitted.
    </div>

    <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbLivewireWorkspace' => true,'class' => 'ndb:border-l-0 ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-livewire-workspace' => true,'class' => 'ndb:border-l-0 ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'livewireDetailOpen','listRef' => 'livewireList']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'livewireDetailOpen','list-ref' => 'livewireList']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('controls', null, []); ?> 
                <?php echo $__env->make('newdebugbar::livewire.livewire.controls', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
             <?php $__env->endSlot(); ?>

             <?php $__env->slot('list', null, ['data-ndb-livewire-list' => true,'class' => 'ndb:divide-y-0 ndb:p-0']); ?> 
                <template x-if="livewireTab === 'activity'">
                    <div data-ndb-livewire-activity>
                        <?php echo $__env->make('newdebugbar::livewire.livewire.activity', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </template>

                <template x-if="livewireTab === 'components'">
                    <div data-ndb-livewire-components>
                        <?php echo $__env->make('newdebugbar::livewire.livewire.components', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </template>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'livewireDetailOpen','detailRef' => 'livewireDetail','detailLabel' => 'Selected Livewire details','backLabel' => 'Livewire','closeAction' => 'livewireDetailOpen = false','id' => 'newdebugbar-livewire-detail','dataNdbLivewireDetailPane' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'livewireDetailOpen','detail-ref' => 'livewireDetail','detail-label' => 'Selected Livewire details','back-label' => 'Livewire','close-action' => 'livewireDetailOpen = false','id' => 'newdebugbar-livewire-detail','data-ndb-livewire-detail-pane' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('back', null, []); ?> 
                <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbLivewireDetailBack' => true,'@click' => 'livewireDetailOpen = false','label' => 'Livewire','class' => 'ndb:bg-transparent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-detail-back' => true,'@click' => 'livewireDetailOpen = false','label' => 'Livewire','class' => 'ndb:bg-transparent']); ?>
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

            <template x-if="livewireTab === 'activity'">
                <div class="ndb:flex ndb:min-h-0 ndb:flex-1 ndb:flex-col">
                    <template x-if="selectedLivewireActivity">
                        <?php echo $__env->make('newdebugbar::livewire.livewire.activity-detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </template>

                    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['dataNdbLivewireActivityDetailEmpty' => 'selection','label' => 'Choose an interaction to inspect what changed.','xShow.important' => '! selectedLivewireActivity && filteredLivewireActivity.length > 0','class' => 'ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-activity-detail-empty' => 'selection','label' => 'Choose an interaction to inspect what changed.','x-show.important' => '! selectedLivewireActivity && filteredLivewireActivity.length > 0','class' => 'ndb:flex-1']); ?>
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
                    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['dataNdbLivewireActivityDetailEmpty' => 'filter','label' => 'No activity matches this view.','xShow.important' => 'filteredLivewireActivity.length === 0','class' => 'ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-activity-detail-empty' => 'filter','label' => 'No activity matches this view.','x-show.important' => 'filteredLivewireActivity.length === 0','class' => 'ndb:flex-1']); ?>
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
                </div>
            </template>

            <template x-if="livewireTab === 'components'">
                <div class="ndb:flex ndb:min-h-0 ndb:flex-1 ndb:flex-col">
                    <template x-if="selectedLivewireComponent">
                        <?php echo $__env->make('newdebugbar::livewire.livewire.component-detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </template>

                    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['dataNdbLivewireComponentDetailEmpty' => 'selection','label' => 'Choose a mounted component to inspect its state.','xShow.important' => '! selectedLivewireComponent && matchingLivewireComponents.length > 0','class' => 'ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-component-detail-empty' => 'selection','label' => 'Choose a mounted component to inspect its state.','x-show.important' => '! selectedLivewireComponent && matchingLivewireComponents.length > 0','class' => 'ndb:flex-1']); ?>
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
                    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['dataNdbLivewireComponentDetailEmpty' => 'filter','label' => 'No components match this search.','xShow.important' => 'matchingLivewireComponents.length === 0','class' => 'ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-component-detail-empty' => 'filter','label' => 'No components match this search.','x-show.important' => 'matchingLivewireComponents.length === 0','class' => 'ndb:flex-1']); ?>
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
                </div>
            </template>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\livewire.blade.php ENDPATH**/ ?>