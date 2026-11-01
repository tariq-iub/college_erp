<template x-if="! selectedHttpClientRequest.response">
    <div class="ndb:mt-3 ndb:sm:mt-5">
        <p class="ndb:text-xs ndb:font-semibold">No HTTP response was received.</p>
        <?php if (isset($component)) { $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-list','data' => ['xShow.important' => 'selectedHttpClientRequest.exception_class || selectedHttpClientRequest.exception_message','class' => 'ndb:mt-3 ndb:sm:mt-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show.important' => 'selectedHttpClientRequest.exception_class || selectedHttpClientRequest.exception_message','class' => 'ndb:mt-3 ndb:sm:mt-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Exception','xShow.important' => 'selectedHttpClientRequest.exception_class']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Exception','x-show.important' => 'selectedHttpClientRequest.exception_class']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all ndb:font-mono ndb:text-[11px]','x-text' => 'selectedHttpClientRequest.exception_class']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Message','tone' => 'danger','xShow.important' => 'selectedHttpClientRequest.exception_message']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Message','tone' => 'danger','x-show.important' => 'selectedHttpClientRequest.exception_message']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedHttpClientRequest.exception_message']); ?>  <?php $__env->endSlot(); ?>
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
</template>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-no-response.blade.php ENDPATH**/ ?>