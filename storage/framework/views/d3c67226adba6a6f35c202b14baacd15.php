<div data-ndb-notification-detail-panel="payload" class="ndb:space-y-3 ndb:p-3 ndb:sm:space-y-5 ndb:sm:p-4">
    <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => ['label' => 'Application payload','language' => 'json']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Application payload','language' => 'json']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('aside', null, []); ?> 
            <span
                x-show="selectedNotification.locale"
                class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                x-text="'Locale ' + selectedNotification.locale"
            ></span>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('value', null, ['x-text' => 'formatNotificationEvidence(selectedNotification.notification_data)']); ?>  <?php $__env->endSlot(); ?>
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

    <section class="ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:pt-4 ndb:dark:border-zinc-800">
        <div class="ndb:flex ndb:items-center ndb:justify-between ndb:gap-3">
            <h4 class="ndb:text-xs ndb:font-bold">Channel evidence</h4>
            <span
                class="ndb:text-xs ndb:font-bold ndb:text-zinc-500 ndb:dark:text-zinc-400"
                x-text="selectedNotificationDelivery?.channel_label"
            ></span>
        </div>
        <?php if (isset($component)) { $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-list','data' => ['class' => 'ndb:mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ndb:mt-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Destination','xShow.important' => 'selectedNotificationDelivery?.destination_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Destination','x-show.important' => 'selectedNotificationDelivery?.destination_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => 'selectedNotificationDelivery?.destination_label']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Status','xShow.important' => 'selectedNotificationDelivery?.status_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Status','x-show.important' => 'selectedNotificationDelivery?.status_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedNotificationDelivery?.status_label']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Response type','xShow.important' => 'selectedNotificationDelivery?.response_type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Response type','x-show.important' => 'selectedNotificationDelivery?.response_type']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => 'selectedNotificationDelivery?.response_type']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Exception','xShow.important' => 'selectedNotificationDelivery?.exception_class']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Exception','x-show.important' => 'selectedNotificationDelivery?.exception_class']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all ndb:font-mono ndb:text-xs','x-text' => 'selectedNotificationDelivery?.exception_class']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Failed at','xShow.important' => 'selectedNotificationDelivery?.exception_location']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Failed at','x-show.important' => 'selectedNotificationDelivery?.exception_location']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => '
                        selectedNotificationDelivery?.exception_location
                            ? selectedNotificationDelivery.exception_location.file +
                              \':\' +
                              selectedNotificationDelivery.exception_location.line
                            : \'\'
                    ']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Message ID','xShow.important' => 'selectedNotificationDelivery?.mail_message_id']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Message ID','x-show.important' => 'selectedNotificationDelivery?.mail_message_id']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => 'selectedNotificationDelivery?.mail_message_id']); ?>  <?php $__env->endSlot(); ?>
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
        <?php if (isset($component)) { $__componentOriginalaeed08cb527b9a3c3572468fd59ec861 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.code-block','data' => ['language' => 'json','class' => 'ndb:mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::code-block'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => 'json','class' => 'ndb:mt-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('value', null, ['x-text' => '
                    formatNotificationEvidence(
                        selectedNotificationDelivery?.response,
                        \'No provider response was captured.\',
                    )
                ']); ?>  <?php $__env->endSlot(); ?>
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
        <div x-show="selectedNotificationDelivery?.status === 'failed'" class="ndb:mt-3">
            <p
                x-show="selectedNotificationDelivery?.failure_message"
                class="ndb:rounded-lg ndb:bg-red-50 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:leading-5 ndb:text-red-700 ndb:dark:bg-red-950/30 ndb:dark:text-red-300"
                x-text="selectedNotificationDelivery?.failure_message"
            ></p>
            <?php if (isset($component)) { $__componentOriginalaeed08cb527b9a3c3572468fd59ec861 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.code-block','data' => ['language' => 'json','class' => 'ndb:mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::code-block'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => 'json','class' => 'ndb:mt-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => '
                        formatNotificationEvidence(
                            selectedNotificationDelivery?.failure_data,
                            \'No extra failure data was captured.\',
                        )
                    ']); ?>  <?php $__env->endSlot(); ?>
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
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => ['label' => 'Anonymous routes','language' => 'json','xShow' => 'Object.keys(selectedNotification.routes).length > 0','class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:pt-4 ndb:dark:border-zinc-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Anonymous routes','language' => 'json','x-show' => 'Object.keys(selectedNotification.routes).length > 0','class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:pt-4 ndb:dark:border-zinc-800']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('value', null, ['x-text' => 'formatNotificationEvidence(selectedNotification.routes)']); ?>  <?php $__env->endSlot(); ?>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\notification-payload-panel.blade.php ENDPATH**/ ?>