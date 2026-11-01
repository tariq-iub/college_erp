<div data-ndb-http-client-detail-panel="request" class="ndb:p-3 ndb:sm:p-4">
    <div class="ndb:flex ndb:flex-wrap ndb:items-center ndb:justify-between ndb:gap-3">
        <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['bordered' => false,'layout' => 'inline','dataNdbHttpClientRequestFacts' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['bordered' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'layout' => 'inline','data-ndb-http-client-request-facts' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Request size','xShow.important' => 'selectedHttpClientRequest.request_body_size_label !== \'—\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Request size','x-show.important' => 'selectedHttpClientRequest.request_body_size_label !== \'—\'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:tabular-nums','x-text' => 'selectedHttpClientRequest.request_body_size_label']); ?>  <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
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

        <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'code','dataNdbHttpClientCopyCurl' => true,'copyExpression' => 'selectedHttpClientRequest.curl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'code','data-ndb-http-client-copy-curl' => true,'copy-expression' => 'selectedHttpClientRequest.curl']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            Copy safe cURL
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

    <template x-if="selectedHttpClientRequest.request_has_headers || selectedHttpClientRequest.request_has_body">
        <div class="ndb:mt-4 ndb:space-y-4">
            <template x-if="selectedHttpClientRequest.request_has_body">
                <div>
                    <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => ['label' => 'Request body','dataNdbHttpClientBody' => 'request']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Request body','data-ndb-http-client-body' => 'request']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('aside', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'copy','dataNdbHttpClientCopyBody' => 'request','copyExpression' => 'formatHttpClientEvidence(selectedHttpClientRequest.request?.body)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'copy','data-ndb-http-client-copy-body' => 'request','copy-expression' => 'formatHttpClientEvidence(selectedHttpClientRequest.request?.body)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                Copy body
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
                         <?php $__env->slot('value', null, ['x-text' => 'formatHttpClientEvidence(selectedHttpClientRequest.request?.body)']); ?>  <?php $__env->endSlot(); ?>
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
                    <p
                        data-ndb-http-client-capture-limit="request"
                        x-show.important="
                            /\[maximum depth reached\]|&quot;__truncated__&quot;\s*:/.test(
                                JSON.stringify(selectedHttpClientRequest.request?.body ?? null),
                            )
                        "
                        class="ndb:mt-2 ndb:text-xs ndb:leading-5"
                    >
                        Some body values were omitted at the capture limits.
                    </p>
                </div>
            </template>
            <template x-if="selectedHttpClientRequest.request_has_headers">
                <?php if (isset($component)) { $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-disclosure','data' => ['label' => 'Request headers','resetOn' => 'selectedHttpClientRequest.execution + \':\' + httpClientDetailTab','dataNdbHttpClientHeaders' => 'request']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-disclosure'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Request headers','reset-on' => 'selectedHttpClientRequest.execution + \':\' + httpClientDetailTab','data-ndb-http-client-headers' => 'request']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                     <?php $__env->slot('count', null, ['x-show.important' => '
                            selectedHttpClientRequest.request?.headers &&
                            typeof selectedHttpClientRequest.request.headers === \'object\'
                        ','x-text' => '
                            Object.keys(selectedHttpClientRequest.request?.headers ?? {}).filter(
                                (name) => name !== \'__truncated__\',
                            ).length
                        ']); ?>  <?php $__env->endSlot(); ?>
                    <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('value', null, ['x-text' => 'formatHttpClientEvidence(selectedHttpClientRequest.request?.headers)']); ?>  <?php $__env->endSlot(); ?>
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
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2)): ?>
<?php $attributes = $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2; ?>
<?php unset($__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal894deb4b8732b01bfcbe177ea68db4c2)): ?>
<?php $component = $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2; ?>
<?php unset($__componentOriginal894deb4b8732b01bfcbe177ea68db4c2); ?>
<?php endif; ?>
            </template>
        </div>
    </template>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-request-panel.blade.php ENDPATH**/ ?>