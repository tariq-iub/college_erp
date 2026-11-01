<?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'httpClientDetailOpen','detailRef' => 'httpClientDetail','detailLabel' => 'Selected outbound HTTP request details','backLabel' => 'Requests','closeAction' => 'httpClientDetailOpen = false','dataNdbHttpClientDetail' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'httpClientDetailOpen','detail-ref' => 'httpClientDetail','detail-label' => 'Selected outbound HTTP request details','back-label' => 'Requests','close-action' => 'httpClientDetailOpen = false','data-ndb-http-client-detail' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('back', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbHttpClientDetailBack' => true,'@click' => 'httpClientDetailOpen = false','label' => 'Requests']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-http-client-detail-back' => true,'@click' => 'httpClientDetailOpen = false','label' => 'Requests']); ?>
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

    <template x-if="selectedHttpClientRequest">
        <div class="ndb:flex ndb:flex-col">
            <?php if (isset($component)) { $__componentOriginaldb16dc45496e17f33f32a3532064d057 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldb16dc45496e17f33f32a3532064d057 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.http-client-header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::http-client-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldb16dc45496e17f33f32a3532064d057)): ?>
<?php $attributes = $__attributesOriginaldb16dc45496e17f33f32a3532064d057; ?>
<?php unset($__attributesOriginaldb16dc45496e17f33f32a3532064d057); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldb16dc45496e17f33f32a3532064d057)): ?>
<?php $component = $__componentOriginaldb16dc45496e17f33f32a3532064d057; ?>
<?php unset($__componentOriginaldb16dc45496e17f33f32a3532064d057); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalc78abb44c070fc3a3728ff09ecc9ec0a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc78abb44c070fc3a3728ff09ecc9ec0a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.http-client-detail-tabs','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::http-client-detail-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc78abb44c070fc3a3728ff09ecc9ec0a)): ?>
<?php $attributes = $__attributesOriginalc78abb44c070fc3a3728ff09ecc9ec0a; ?>
<?php unset($__attributesOriginalc78abb44c070fc3a3728ff09ecc9ec0a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc78abb44c070fc3a3728ff09ecc9ec0a)): ?>
<?php $component = $__componentOriginalc78abb44c070fc3a3728ff09ecc9ec0a; ?>
<?php unset($__componentOriginalc78abb44c070fc3a3728ff09ecc9ec0a); ?>
<?php endif; ?>

            <div>
                <template x-if="httpClientDetailTab === 'response'">
                    <?php if (isset($component)) { $__componentOriginal39bf548a601e70af83918c9a6051087a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal39bf548a601e70af83918c9a6051087a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.http-client-response-panel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::http-client-response-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal39bf548a601e70af83918c9a6051087a)): ?>
<?php $attributes = $__attributesOriginal39bf548a601e70af83918c9a6051087a; ?>
<?php unset($__attributesOriginal39bf548a601e70af83918c9a6051087a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal39bf548a601e70af83918c9a6051087a)): ?>
<?php $component = $__componentOriginal39bf548a601e70af83918c9a6051087a; ?>
<?php unset($__componentOriginal39bf548a601e70af83918c9a6051087a); ?>
<?php endif; ?>
                </template>

                <template x-if="httpClientDetailTab === 'request'">
                    <?php if (isset($component)) { $__componentOriginal9d1a31cd7a968f2f8c163b856a6c186a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d1a31cd7a968f2f8c163b856a6c186a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.http-client-request-panel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::http-client-request-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d1a31cd7a968f2f8c163b856a6c186a)): ?>
<?php $attributes = $__attributesOriginal9d1a31cd7a968f2f8c163b856a6c186a; ?>
<?php unset($__attributesOriginal9d1a31cd7a968f2f8c163b856a6c186a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d1a31cd7a968f2f8c163b856a6c186a)): ?>
<?php $component = $__componentOriginal9d1a31cd7a968f2f8c163b856a6c186a; ?>
<?php unset($__componentOriginal9d1a31cd7a968f2f8c163b856a6c186a); ?>
<?php endif; ?>
                </template>

                <template x-if="selectedHttpClientRequest.has_source">
                    <?php if (isset($component)) { $__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-panel','data' => ['frames' => 'selectedHttpClientRequest.stack ?? []','resetOn' => 'selectedHttpClientRequest.execution + \':\' + httpClientDetailTab','dataNdbHttpClientSourceFacts' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => 'selectedHttpClientRequest.stack ?? []','reset-on' => 'selectedHttpClientRequest.execution + \':\' + httpClientDetailTab','data-ndb-http-client-source-facts' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <template x-if="selectedHttpClientRequest.callsite_label">
                            <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Source','dataNdbHttpClientPrimarySource' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Source','data-ndb-http-client-primary-source' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('value', null, []); ?> 
                                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => [':ariaLabel' => '\'Copy source \' + selectedHttpClientRequest.callsite_label','copyExpression' => 'selectedHttpClientRequest.callsite_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([':aria-label' => '\'Copy source \' + selectedHttpClientRequest.callsite_label','copy-expression' => 'selectedHttpClientRequest.callsite_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                         <?php $__env->slot('value', null, ['data-ndb-http-client-detail-source' => true,':title' => 'selectedHttpClientRequest.callsite_label','x-text' => 'selectedHttpClientRequest.callsite_label']); ?>  <?php $__env->endSlot(); ?>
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
<?php if (isset($__attributesOriginal3a6837018e77aafb3e34cdc7f346f709)): ?>
<?php $attributes = $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709; ?>
<?php unset($__attributesOriginal3a6837018e77aafb3e34cdc7f346f709); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3a6837018e77aafb3e34cdc7f346f709)): ?>
<?php $component = $__componentOriginal3a6837018e77aafb3e34cdc7f346f709; ?>
<?php unset($__componentOriginal3a6837018e77aafb3e34cdc7f346f709); ?>
<?php endif; ?>
                        </template>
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
        </div>
    </template>

    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['label' => 'Choose a request to inspect its evidence.','xShow.important' => '! selectedHttpClientRequest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Choose a request to inspect its evidence.','x-show.important' => '! selectedHttpClientRequest']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-detail.blade.php ENDPATH**/ ?>