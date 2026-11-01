
<?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'authorizationDetailOpen','detailRef' => 'authorizationDetail','detailLabel' => 'Selected authorization decision details','backLabel' => 'Decisions','closeAction' => 'closeAuthorizationDetail()','dataNdbAuthorizationDetail' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'authorizationDetailOpen','detail-ref' => 'authorizationDetail','detail-label' => 'Selected authorization decision details','back-label' => 'Decisions','close-action' => 'closeAuthorizationDetail()','data-ndb-authorization-detail' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('back', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbAuthorizationDetailBack' => true,'@click' => 'closeAuthorizationDetail()','label' => 'Decisions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-authorization-detail-back' => true,'@click' => 'closeAuthorizationDetail()','label' => 'Decisions']); ?>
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

    <template x-if="selectedAuthorizationDecision">
        <div class="ndb:flex ndb:flex-col">
            <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['layout' => 'wrap','dataNdbAuthorizationHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['layout' => 'wrap','data-ndb-authorization-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('title', null, []); ?> 
                    <h3
                        data-ndb-authorization-detail-ability
                        class="ndb:min-w-0 ndb:break-words ndb:text-base ndb:font-bold ndb:leading-6"
                        x-text="selectedAuthorizationDecision.ability"
                    ></h3>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('aside', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'copy','dataNdbAuthorizationCopyEvidence' => true,'copyExpression' => 'selectedAuthorizationDecision.copy_evidence']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'copy','data-ndb-authorization-copy-evidence' => true,'copy-expression' => 'selectedAuthorizationDecision.copy_evidence']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        Copy evidence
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
<?php if (isset($__attributesOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $attributes = $__attributesOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__attributesOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $component = $__componentOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__componentOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>

            <div data-ndb-authorization-detail-panel="combined" class="ndb:p-0">
                <div class="ndb:space-y-3 ndb:p-3 ndb:sm:space-y-5 ndb:sm:p-4">
                    <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['columns' => '2','bordered' => false,'dataNdbAuthorizationMetadata' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['columns' => '2','bordered' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'data-ndb-authorization-metadata' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Result']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Result']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, ['data-ndb-authorization-detail-result' => true,':class' => 'selectedAuthorizationDecision.result === \'allowed\'
                                    ? \'ndb:text-emerald-700 ndb:dark:text-emerald-300\'
                                    : \'ndb:text-red-700 ndb:dark:text-red-300\'','class' => 'ndb:text-xs ndb:font-bold','x-text' => 'selectedAuthorizationDecision.result_label']); ?>  <?php $__env->endSlot(); ?>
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

                        <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'User','dataNdbAuthorizationUserDetail' => true,'class' => 'ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'User','data-ndb-authorization-user-detail' => true,'class' => 'ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, []); ?> 
                                <span
                                    class="ndb:block ndb:truncate ndb:text-xs ndb:font-semibold"
                                    x-text="selectedAuthorizationDecision.user_label"
                                ></span>
                                <code
                                    x-show.important="selectedAuthorizationDecision.user_type !== null"
                                    class="ndb:mt-0.5 ndb:block ndb:truncate ndb:font-mono ndb:text-xs ndb:text-zinc-400"
                                    x-text="selectedAuthorizationDecision.user_type"
                                ></code>
                                <span
                                    x-show.important="selectedAuthorizationDecision.user_identifier !== null"
                                    class="ndb:mt-0.5 ndb:flex ndb:min-w-0 ndb:gap-1.5 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                >
                                    <span x-text="selectedAuthorizationDecision.user_identifier_name ?? 'Identifier'"></span>
                                    <span
                                        class="ndb:min-w-0 ndb:truncate ndb:font-semibold ndb:tabular-nums"
                                        x-text="selectedAuthorizationDecision.user_identifier"
                                    ></span>
                                </span>
                             <?php $__env->endSlot(); ?>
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

                    <section
                        data-ndb-authorization-response
                        x-show.important="
                            selectedAuthorizationDecision.result_message !== null ||
                            selectedAuthorizationDecision.result_code !== null ||
                            selectedAuthorizationDecision.result_status !== null
                        "
                        class="ndb:p-0"
                    >
                        <h4 class="ndb:text-xs ndb:font-bold">Authorization response</h4>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Message','xShow.important' => 'selectedAuthorizationDecision.result_message !== null']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Message','x-show.important' => 'selectedAuthorizationDecision.result_message !== null']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('value', null, ['x-text' => 'selectedAuthorizationDecision.result_message']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'Code','xShow.important' => 'selectedAuthorizationDecision.result_code !== null']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Code','x-show.important' => 'selectedAuthorizationDecision.result_code !== null']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('value', null, ['class' => 'ndb:font-semibold','x-text' => 'selectedAuthorizationDecision.result_code']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => ['label' => 'HTTP status','xShow.important' => 'selectedAuthorizationDecision.result_status !== null']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'HTTP status','x-show.important' => 'selectedAuthorizationDecision.result_status !== null']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('value', null, ['class' => 'ndb:font-semibold ndb:tabular-nums','x-text' => 'selectedAuthorizationDecision.result_status']); ?>  <?php $__env->endSlot(); ?>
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
                    </section>

                    <section x-show.important="selectedAuthorizationDecision.arguments.length > 0">
                        <h4 class="ndb:text-xs ndb:font-bold">Arguments</h4>
                        <?php if (isset($component)) { $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-list','data' => ['dataNdbAuthorizationArgumentsDetail' => true,'class' => 'ndb:mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-authorization-arguments-detail' => true,'class' => 'ndb:mt-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <template
                                x-for="argument in selectedAuthorizationDecision.arguments"
                                :key="argument.position"
                            >
                                <?php if (isset($component)) { $__componentOriginalcd742153689dda0fea39b2ad1c37a127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd742153689dda0fea39b2ad1c37a127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-row','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                     <?php $__env->slot('term', null, ['x-text' => 'argument.role_label']); ?>  <?php $__env->endSlot(); ?>
                                     <?php $__env->slot('value', null, ['class' => 'ndb:min-w-0']); ?> 
                                        <span
                                            class="ndb:block ndb:break-words ndb:text-xs ndb:font-semibold ndb:text-zinc-700 ndb:dark:text-zinc-200"
                                            x-text="argument.label"
                                        ></span>
                                        <code
                                            class="ndb:mt-0.5 ndb:block ndb:break-words ndb:font-mono ndb:text-xs ndb:text-zinc-400"
                                            x-text="argument.type"
                                        ></code>
                                        <span
                                            x-show.important="argument.identity_label !== null"
                                            class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                            x-text="argument.identity_label"
                                        ></span>
                                     <?php $__env->endSlot(); ?>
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
                            </template>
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
                    </section>
                </div>

                <?php if (isset($component)) { $__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-panel','data' => ['xShow.important' => '
                        selectedAuthorizationDecision.handler_available ||
                        selectedAuthorizationDecision.handler_source_label ||
                        selectedAuthorizationDecision.callsite_label ||
                        selectedAuthorizationDecision.stack.length > 0
                    ','title' => 'Authorization logic','frames' => 'selectedAuthorizationDecision.stack','columns' => '1','emptyLabel' => 'No application stack was captured for this decision.','class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show.important' => '
                        selectedAuthorizationDecision.handler_available ||
                        selectedAuthorizationDecision.handler_source_label ||
                        selectedAuthorizationDecision.callsite_label ||
                        selectedAuthorizationDecision.stack.length > 0
                    ','title' => 'Authorization logic','frames' => 'selectedAuthorizationDecision.stack','columns' => '1','empty-label' => 'No application stack was captured for this decision.','class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['xShow.important' => '
                            selectedAuthorizationDecision.handler_available ||
                            selectedAuthorizationDecision.handler_source_label
                        ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show.important' => '
                            selectedAuthorizationDecision.handler_available ||
                            selectedAuthorizationDecision.handler_source_label
                        ']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('term', null, ['x-text' => 'selectedAuthorizationDecision.handler_label']); ?>  <?php $__env->endSlot(); ?>
                         <?php $__env->slot('value', null, []); ?> 
                            <code
                                data-ndb-language="php"
                                x-show.important="selectedAuthorizationDecision.handler_available"
                                class="ndb:block ndb:min-w-0 ndb:break-all ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:font-medium ndb:leading-5 ndb:text-zinc-700 ndb:dark:text-zinc-200"
                                x-text="selectedAuthorizationDecision.handler_name"
                            ></code>
                            <template x-if="selectedAuthorizationDecision.handler_source_label">
                                <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['class' => 'ndb:mt-1','dataNdbAuthorizationCopyHandlerSource' => true,'copyExpression' => 'selectedAuthorizationDecision.handler_source_label',':title' => 'selectedAuthorizationDecision.handler_source_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ndb:mt-1','data-ndb-authorization-copy-handler-source' => true,'copy-expression' => 'selectedAuthorizationDecision.handler_source_label',':title' => 'selectedAuthorizationDecision.handler_source_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                     <?php $__env->slot('value', null, ['x-text' => 'selectedAuthorizationDecision.handler_source_label']); ?>  <?php $__env->endSlot(); ?>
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

                    <template
                        x-if="
                            selectedAuthorizationDecision.stack.length === 0 &&
                            selectedAuthorizationDecision.callsite_label
                        "
                    >
                        <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Checked from']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Checked from']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, []); ?> 
                                <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbAuthorizationCopyCallsite' => true,'copyExpression' => 'selectedAuthorizationDecision.callsite_label',':title' => 'selectedAuthorizationDecision.callsite_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-authorization-copy-callsite' => true,'copy-expression' => 'selectedAuthorizationDecision.callsite_label',':title' => 'selectedAuthorizationDecision.callsite_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                     <?php $__env->slot('value', null, ['x-text' => 'selectedAuthorizationDecision.callsite_label']); ?>  <?php $__env->endSlot(); ?>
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

                <p class="ndb:px-3 ndb:pb-3 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:sm:px-4 ndb:sm:pb-4 ndb:dark:text-zinc-400">
                    Gate before or after hooks can change the final result and are not identified here.
                </p>
            </div>
        </div>
    </template>

    <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['xShow.important' => '! selectedAuthorizationDecision','label' => 'Choose a decision to inspect its evidence.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show.important' => '! selectedAuthorizationDecision','label' => 'Choose a decision to inspect its evidence.']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\authorization-detail.blade.php ENDPATH**/ ?>