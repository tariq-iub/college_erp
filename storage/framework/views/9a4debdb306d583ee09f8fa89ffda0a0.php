<template x-if="mailDetailTab === 'message'">
    <div data-ndb-mail-detail-panel="message" class="ndb:p-3 ndb:sm:p-4">
        <?php if (isset($component)) { $__componentOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b0f0c161e2b3cdb3914d94f7e6a0663 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-definition-list','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-definition-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <template
                x-for="
                    field in
                    [
                        ['From', selectedMailMessage.from],
                        ['To', selectedMailMessage.to],
                        ['CC', selectedMailMessage.cc],
                        ['BCC', selectedMailMessage.bcc],
                        ['Reply to', selectedMailMessage.reply_to],
                    ].filter((field) => field[1].length > 0 || ['From', 'To'].includes(field[0]))
                "
                :key="field[0]"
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

                     <?php $__env->slot('term', null, ['x-text' => 'field[0]']); ?>  <?php $__env->endSlot(); ?>
                     <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => 'formatMailAddresses(field[1])']); ?>  <?php $__env->endSlot(); ?>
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

        <section
            x-show="selectedMailMessage.attachments.length > 0"
            class="ndb:mt-4 ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:mt-5 ndb:sm:pt-4 ndb:dark:border-zinc-800"
        >
            <h4 class="ndb:text-xs ndb:font-bold">Attachments</h4>
            <div class="ndb:mt-2 ndb:divide-y ndb:divide-zinc-200/90 ndb:overflow-hidden ndb:rounded-xl ndb:border ndb:border-zinc-200/90 ndb:dark:divide-zinc-800 ndb:dark:border-zinc-800">
                <template x-for="(attachment, index) in selectedMailMessage.attachments" :key="index">
                    <div>
                        <template x-if="attachment.download_url">
                            <a
                                data-ndb-mail-attachment-download
                                :href="attachment.download_url"
                                :download="attachment.name"
                                class="ndb:flex ndb:h-auto ndb:min-w-0 ndb:items-center ndb:gap-3 ndb:bg-transparent ndb:px-3 ndb:py-2.5 ndb:no-underline ndb:transition-colors ndb:hover:bg-zinc-50/80 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-[-2px] ndb:focus-visible:outline-indigo-500 ndb:dark:hover:bg-zinc-900/60"
                            >
                                <span class="ndb:min-w-0 ndb:flex-1">
                                    <span
                                        class="ndb:block ndb:truncate ndb:text-xs ndb:font-semibold"
                                        x-text="attachment.name"
                                    ></span>
                                    <span class="ndb:mt-0.5 ndb:flex ndb:min-w-0 ndb:flex-wrap ndb:gap-x-2 ndb:text-xs ndb:text-zinc-400">
                                        <span class="ndb:truncate" x-text="attachment.content_type"></span>
                                        <span class="ndb:tabular-nums" x-text="attachment.size_label"></span>
                                    </span>
                                </span>
                                <span class="ndb:flex ndb:shrink-0 ndb:items-center ndb:gap-1.5 ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:dark:text-indigo-300">
                                    Download
                                    <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'download','size' => '3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','size' => '3.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
                                </span>
                            </a>
                        </template>
                        <template x-if="! attachment.download_url">
                            <div class="ndb:flex ndb:min-w-0 ndb:items-center ndb:gap-3 ndb:px-3 ndb:py-2.5">
                                <span class="ndb:min-w-0 ndb:flex-1">
                                    <span
                                        class="ndb:block ndb:truncate ndb:text-xs ndb:font-semibold"
                                        x-text="attachment.name"
                                    ></span>
                                    <span class="ndb:mt-0.5 ndb:flex ndb:min-w-0 ndb:flex-wrap ndb:gap-x-2 ndb:text-xs ndb:text-zinc-400">
                                        <span class="ndb:truncate" x-text="attachment.content_type"></span>
                                        <span class="ndb:tabular-nums" x-text="attachment.size_label"></span>
                                    </span>
                                </span>
                                <span class="ndb:shrink-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-400">
                                    Not retained
                                </span>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
            <p
                x-show="selectedMailMessage.attachment_bodies_omitted > 0"
                class="ndb:mt-2 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400"
            >
                <span x-text="selectedMailMessage.attachment_bodies_omitted"></span>
                <span x-text="selectedMailMessage.attachment_bodies_omitted === 1 ? 'attachment was' : 'attachments were'"></span>
                not retained because the message exceeded the capture budget or the file could not be read.
            </p>
        </section>

        <section class="ndb:mt-4 ndb:border-t ndb:border-zinc-200/90 ndb:pt-3 ndb:sm:mt-5 ndb:sm:pt-4 ndb:dark:border-zinc-800">
            <h4 class="ndb:text-xs ndb:font-bold">Delivery details</h4>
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

                <template
                    x-for="
                        field in
                        [
                            ['Sender', selectedMailMessage.sender],
                            ['Return path', selectedMailMessage.return_path],
                            ['Date', selectedMailMessage.date],
                            ['Message ID', selectedMailMessage.transport_message_id],
                            ['Default mailer', selectedMailMessage.mailer],
                            ['Transport', selectedMailMessage.transport],
                            ['Connection', selectedMailMessage.connection],
                            ['Queue', selectedMailMessage.queue],
                            ['Job ID', selectedMailMessage.job_id],
                            ['Delay seconds', selectedMailMessage.delay_seconds],
                        ].filter((field) => field[1])
                    "
                    :key="field[0]"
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

                         <?php $__env->slot('term', null, ['x-text' => 'field[0]']); ?>  <?php $__env->endSlot(); ?>
                         <?php $__env->slot('value', null, ['class' => 'ndb:break-all','x-text' => 'field[1]']); ?>  <?php $__env->endSlot(); ?>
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

        <p
            x-show="
                selectedMailMessage.truncated ||
                selectedMailMessage.addresses_omitted > 0 ||
                selectedMailMessage.attachment_bodies_omitted > 0 ||
                selectedMailMessage.attachment_metadata_omitted > 0
            "
            class="ndb:mt-3 ndb:rounded-lg ndb:bg-amber-50 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:leading-5 ndb:text-amber-700 ndb:sm:mt-4 ndb:dark:bg-amber-950/35 ndb:dark:text-amber-300"
        >
            Some message data was bounded to keep this profile responsive.
        </p>
    </div>
</template>

<template x-if="mailDetailTab === 'source'">
    <div data-ndb-mail-detail-panel="source">
        <?php if (isset($component)) { $__componentOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale418ed25ba8f252d9ce0b185e1b58ad7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-panel','data' => ['frames' => 'selectedMailMessage.stack']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => 'selectedMailMessage.stack']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Mailable or notification','code' => true,'xShow.important' => 'selectedMailMessage.source']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mailable or notification','code' => true,'x-show.important' => 'selectedMailMessage.source']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedMailMessage.source']); ?>  <?php $__env->endSlot(); ?>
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
            <?php if (isset($component)) { $__componentOriginal3a6837018e77aafb3e34cdc7f346f709 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a6837018e77aafb3e34cdc7f346f709 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-fact','data' => ['label' => 'Triggered at','xShow.important' => 'selectedMailMessage.callsite?.file']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Triggered at','x-show.important' => 'selectedMailMessage.callsite?.file']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('value', null, ['x-text' => 'selectedMailMessage.callsite_label']); ?>  <?php $__env->endSlot(); ?>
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
    </div>
</template>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\mail-message-details.blade.php ENDPATH**/ ?>