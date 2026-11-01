<div data-ndb-cache-detail-content class="ndb:flex ndb:flex-col">
    <div class="ndb:p-3 ndb:sm:p-4">
        <?php if (isset($component)) { $__componentOriginalfc0385c7d1fe57594293f6811084ded5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc0385c7d1fe57594293f6811084ded5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.cache-overview-facts','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::cache-overview-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc0385c7d1fe57594293f6811084ded5)): ?>
<?php $attributes = $__attributesOriginalfc0385c7d1fe57594293f6811084ded5; ?>
<?php unset($__attributesOriginalfc0385c7d1fe57594293f6811084ded5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc0385c7d1fe57594293f6811084ded5)): ?>
<?php $component = $__componentOriginalfc0385c7d1fe57594293f6811084ded5; ?>
<?php unset($__componentOriginalfc0385c7d1fe57594293f6811084ded5); ?>
<?php endif; ?>

        <template x-if="selectedCacheOperation.has_value">
            <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => ['label' => 'Value','dataNdbCacheValue' => true,'class' => 'ndb:mt-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Value','data-ndb-cache-value' => true,'class' => 'ndb:mt-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedCacheOperation.value_display']); ?>  <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal883a85a8db43a4e19505799dd4af2e49)): ?>
<?php $attributes = $__attributesOriginal883a85a8db43a4e19505799dd4af2e49; ?>
<?php unset($__attributesOriginal883a85a8db43a4e19505799dd4af2e49); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal883a85a8db43a4e19505799dd4af2e49)): ?>
<?php $component = $__componentOriginal883a85a8db43a4e19505799dd4af2e49; ?>
<?php unset($__componentOriginal883a85a8db43a4e19505799dd4af2e49); ?>
<?php endif; ?>
        </template>

        <?php if (isset($component)) { $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-list','data' => ['xShow.important' => '
                [\'write\', \'write_failed\'].includes(selectedCacheOperation.operation) ||
                selectedCacheOperation.duration_scope === \'batch\' ||
                (selectedCacheOperation.failed && selectedCacheOperation.exception_message)
            ','class' => 'ndb:mt-3 ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:mt-4 ndb:sm:pt-4 ndb:dark:border-zinc-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show.important' => '
                [\'write\', \'write_failed\'].includes(selectedCacheOperation.operation) ||
                selectedCacheOperation.duration_scope === \'batch\' ||
                (selectedCacheOperation.failed && selectedCacheOperation.exception_message)
            ','class' => 'ndb:mt-3 ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:mt-4 ndb:sm:pt-4 ndb:dark:border-zinc-800']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Lifetime','xShow.important' => '[\'write\', \'write_failed\'].includes(selectedCacheOperation.operation)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Lifetime','x-show.important' => '[\'write\', \'write_failed\'].includes(selectedCacheOperation.operation)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedCacheOperation.lifetime_label']); ?>  <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Timing context','xShow.important' => 'selectedCacheOperation.duration_scope === \'batch\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Timing context','x-show.important' => 'selectedCacheOperation.duration_scope === \'batch\'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => '\'Shared across a batch of \' + selectedCacheOperation.batch_size + \' operations.\'']); ?>  <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Failure','tone' => 'danger','xShow.important' => 'selectedCacheOperation.failed && selectedCacheOperation.exception_message']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Failure','tone' => 'danger','x-show.important' => 'selectedCacheOperation.failed && selectedCacheOperation.exception_message']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedCacheOperation.exception_message']); ?>  <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $attributes = $__attributesOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__attributesOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd742153689dda0fea39b2ad1c37a127)): ?>
<?php $component = $__componentOriginalcd742153689dda0fea39b2ad1c37a127; ?>
<?php unset($__componentOriginalcd742153689dda0fea39b2ad1c37a127); ?>
<?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663)): ?>
<?php $attributes = $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663; ?>
<?php unset($__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663)): ?>
<?php $component = $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663; ?>
<?php unset($__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663); ?>
<?php endif; ?>
    </div>

    <template x-if="selectedCacheOperation.callsite?.file || (selectedCacheOperation.stack ?? []).length > 0">
        <?php if (isset($component)) { $__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-panel','data' => ['frames' => 'selectedCacheOperation.stack ?? []','resetOn' => 'selectedCacheOperation.execution','dataNdbCacheSource' => true,'class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => 'selectedCacheOperation.stack ?? []','reset-on' => 'selectedCacheOperation.execution','data-ndb-cache-source' => true,'class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Source','xShow.important' => 'selectedCacheOperation.callsite?.file']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Source','x-show.important' => 'selectedCacheOperation.callsite?.file']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, []); ?> 
                    <template x-if="selectedCacheOperation.callsite?.file">
                        <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => [':ariaLabel' => '\'Copy source \' + selectedCacheOperation.source_label','copyExpression' => 'selectedCacheOperation.source_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([':aria-label' => '\'Copy source \' + selectedCacheOperation.source_label','copy-expression' => 'selectedCacheOperation.source_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, [':title' => 'selectedCacheOperation.source_label','x-text' => 'selectedCacheOperation.source_label']); ?>  <?php $__env->endSlot(); ?>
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
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7)): ?>
<?php $attributes = $__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7; ?>
<?php unset($__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7)): ?>
<?php $component = $__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7; ?>
<?php unset($__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7); ?>
<?php endif; ?>
    </template>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\cache-overview-panel.blade.php ENDPATH**/ ?>