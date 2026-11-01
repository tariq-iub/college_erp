<?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['dataNdbMailHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-mail-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('title', null, []); ?> 
        <h3
            data-ndb-mail-detail-subject
            class="ndb:break-words ndb:text-base ndb:font-bold ndb:leading-6"
            x-text="selectedMailMessage.subject"
        ></h3>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('aside', null, []); ?> 
        <div class="ndb:flex ndb:shrink-0 ndb:items-center ndb:justify-self-end ndb:gap-2">
            <span
                x-show.important="selectedMailMessage.lifecycle === 'after_response'"
                class="ndb:rounded-md ndb:bg-indigo-100 ndb:px-2 ndb:py-1 ndb:text-xs ndb:font-semibold ndb:text-indigo-700 ndb:dark:bg-indigo-950 ndb:dark:text-indigo-300"
            >After response</span>
            <?php if (isset($component)) { $__componentOriginal5b4035cce5ea3315e2c9b9f19d6c96e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b4035cce5ea3315e2c9b9f19d6c96e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mail-actions','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mail-actions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b4035cce5ea3315e2c9b9f19d6c96e9)): ?>
<?php $attributes = $__attributesOriginal5b4035cce5ea3315e2c9b9f19d6c96e9; ?>
<?php unset($__attributesOriginal5b4035cce5ea3315e2c9b9f19d6c96e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b4035cce5ea3315e2c9b9f19d6c96e9)): ?>
<?php $component = $__componentOriginal5b4035cce5ea3315e2c9b9f19d6c96e9; ?>
<?php unset($__componentOriginal5b4035cce5ea3315e2c9b9f19d6c96e9); ?>
<?php endif; ?>
        </div>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('identity', null, ['data-ndb-mail-recipient' => true]); ?> 
        <dl class="ndb:space-y-2">
            <div class="ndb:grid ndb:grid-cols-[4.75rem_minmax(0,1fr)] ndb:items-baseline ndb:gap-2">
                <dt class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400">Recipients</dt>
                <dd
                    :title="formatMailAddresses(selectedMailMessage.to)"
                    class="ndb:flex ndb:min-w-0 ndb:items-baseline ndb:gap-2"
                >
                    <span
                        class="ndb:truncate ndb:text-xs ndb:font-semibold ndb:text-zinc-700 ndb:dark:text-zinc-200"
                        x-text="selectedMailMessage.to[0] || 'No recipient captured'"
                    ></span>
                    <span
                        x-show.important="selectedMailMessage.to.length > 1"
                        class="ndb:shrink-0 ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:dark:text-indigo-300"
                        x-text="'+' + (selectedMailMessage.to.length - 1) + ' more'"
                    ></span>
                </dd>
            </div>

            <div class="ndb:grid ndb:grid-cols-[4.75rem_minmax(0,1fr)] ndb:items-baseline ndb:gap-2">
                <dt class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400">Sender</dt>
                <dd :title="formatMailAddresses(selectedMailMessage.from)" class="ndb:min-w-0">
                    <span
                        class="ndb:block ndb:truncate ndb:text-xs ndb:font-medium ndb:text-zinc-600 ndb:dark:text-zinc-300"
                        x-text="selectedMailMessage.from[0] || 'No sender captured'"
                    ></span>
                </dd>
            </div>
        </dl>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('metadata', null, ['data-ndb-mail-metadata' => true,'class' => 'ndb:w-full']); ?> 
        <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['bordered' => false,'columns' => '4','dataNdbMailFacts' => true,'class' => 'ndb:w-full ndb:gap-x-3 ndb:p-0 ndb:sm:gap-x-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['bordered' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'columns' => '4','data-ndb-mail-facts' => true,'class' => 'ndb:w-full ndb:gap-x-3 ndb:p-0 ndb:sm:gap-x-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Attachments','dataNdbMailFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Attachments','data-ndb-mail-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, []); ?> 
                    <button
                        type="button"
                        x-show.important="selectedMailMessage.attachment_count > 0"
                        @click="setMailDetailTab('message')"
                        class="ndb:max-w-full ndb:truncate ndb:text-left ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:underline-offset-2 ndb:hover:underline ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-indigo-300"
                        x-text="selectedMailMessage.attachment_summary_label"
                    ></button>
                    <span
                        x-show.important="selectedMailMessage.attachment_count === 0"
                        class="ndb:text-xs ndb:font-semibold ndb:text-zinc-600 ndb:dark:text-zinc-300"
                    >None</span>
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
            <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Duration','dataNdbMailFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Duration','data-ndb-mail-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['class' => 'ndb:truncate ndb:font-semibold ndb:tabular-nums','x-text' => '
                        selectedMailMessage.status === \'sent\'
                            ? selectedMailMessage.duration_label
                            : selectedMailMessage.delay_seconds > 0
                              ? selectedMailMessage.delay_seconds + \' s delay\'
                              : selectedMailMessage.status_label
                    ']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Driver','dataNdbMailFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Driver','data-ndb-mail-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, [':title' => 'selectedMailMessage.delivery_label','class' => 'ndb:truncate ndb:font-semibold','x-text' => 'selectedMailMessage.delivery_label']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Source','dataNdbMailFact' => true,'xShow.important' => 'selectedMailMessage.callsite?.file']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Source','data-ndb-mail-fact' => true,'x-show.important' => 'selectedMailMessage.callsite?.file']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => [':title' => 'selectedMailMessage.callsite_label','@click' => 'setMailDetailTab(\'source\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([':title' => 'selectedMailMessage.callsite_label','@click' => 'setMailDetailTab(\'source\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('value', null, ['x-text' => 'selectedMailMessage.callsite_short_label']); ?>  <?php $__env->endSlot(); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\mail-header.blade.php ENDPATH**/ ?>