
<?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'eventDetailOpen','detailRef' => 'eventDetail','detailLabel' => 'Selected Laravel event details','backLabel' => 'Events','closeAction' => 'closeEventDetail()','dataNdbEventDetail' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'eventDetailOpen','detail-ref' => 'eventDetail','detail-label' => 'Selected Laravel event details','back-label' => 'Events','close-action' => 'closeEventDetail()','data-ndb-event-detail' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('back', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbEventDetailBack' => true,'@click' => 'closeEventDetail()','label' => 'Events']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-event-detail-back' => true,'@click' => 'closeEventDetail()','label' => 'Events']); ?>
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

    <template x-if="! selectedEvent">
        <?php if (isset($component)) { $__componentOriginal5b918a20b7e098fa34b3259bb0c91b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b918a20b7e098fa34b3259bb0c91b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-empty','data' => ['label' => 'No event is selected. Adjust the source filter or search.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No event is selected. Adjust the source filter or search.']); ?>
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
    </template>

    <template x-if="selectedEvent">
        <div class="ndb:flex ndb:flex-col">
            <?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['dataNdbEventHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-event-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('title', null, []); ?> 
                    <div class="ndb:min-w-0">
                        <h3
                            data-ndb-event-detail-title
                            class="ndb:break-words ndb:text-base ndb:font-bold ndb:leading-6"
                            x-text="selectedEvent.display_name"
                        ></h3>
                        <code
                            data-ndb-event-qualified-name
                            x-show.important="selectedEvent.name !== selectedEvent.display_name"
                            :title="selectedEvent.name"
                            class="ndb:mt-1 ndb:block ndb:break-all ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:font-medium ndb:leading-4 ndb:text-zinc-400"
                            x-text="selectedEvent.name"
                        ></code>
                    </div>
                 <?php $__env->endSlot(); ?>
                 <?php $__env->slot('aside', null, []); ?>  <?php $__env->endSlot(); ?>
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

            <?php if (isset($component)) { $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-tabs','data' => ['label' => 'Laravel event detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Laravel event detail']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['overview' => ['Overview', 'eye'], 'payload' => ['Payload', 'database'], 'source' => ['Source', 'code']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbEventDetailTab' => ''.e($tab).'','@click' => 'setEventDetailTab('.e(\Illuminate\Support\Js::from($tab)).')',':ariaPressed' => 'eventDetailTab === '.e(\Illuminate\Support\Js::from($tab)).'','ariaLabel' => ''.e($label).'','class' => 'ndb:h-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-event-detail-tab' => ''.e($tab).'','@click' => 'setEventDetailTab('.e(\Illuminate\Support\Js::from($tab)).')',':aria-pressed' => 'eventDetailTab === '.e(\Illuminate\Support\Js::from($tab)).'','aria-label' => ''.e($label).'','class' => 'ndb:h-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => ''.e($icon).'','size' => '3.5','dataNdbEventDetailTabIcon' => ''.e($tab).'','class' => 'ndb:sm:hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($icon).'','size' => '3.5','data-ndb-event-detail-tab-icon' => ''.e($tab).'','class' => 'ndb:sm:hidden']); ?>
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
                        <span class="ndb:hidden ndb:sm:inline"><?php echo e($label); ?></span>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $attributes = $__attributesOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__attributesOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $component = $__componentOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__componentOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $attributes = $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $component = $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>

            <template x-if="eventDetailTab === 'overview'">
                <div data-ndb-event-detail-panel="overview" class="ndb:p-3 ndb:sm:p-4">
                    <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['columns' => '4','dataNdbEventFacts' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['columns' => '4','data-ndb-event-facts' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Origin','dataNdbEventFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Origin','data-ndb-event-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, ['class' => 'ndb:truncate ndb:font-semibold','x-text' => '
                                    selectedEvent.source === \'application\'
                                        ? selectedEvent.broadcast
                                            ? \'Application broadcast\'
                                            : \'Application\'
                                        : \'Framework\'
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Sequence','dataNdbEventFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Sequence','data-ndb-event-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, ['class' => 'ndb:truncate ndb:font-semibold ndb:tabular-nums','x-text' => '
                                    selectedEvent.first_sequence === selectedEvent.last_sequence
                                        ? \'#\' + selectedEvent.first_sequence
                                        : \'#\' + selectedEvent.first_sequence + \'–\' + selectedEvent.last_sequence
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'Dispatches','dataNdbEventFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Dispatches','data-ndb-event-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, ['class' => 'ndb:truncate ndb:font-semibold ndb:tabular-nums','x-text' => 'selectedEvent.occurrence_count']); ?>  <?php $__env->endSlot(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'First seen','dataNdbEventFact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'First seen','data-ndb-event-fact' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('value', null, ['class' => 'ndb:truncate ndb:font-semibold ndb:tabular-nums','x-text' => 'formatEventTime(selectedEvent.first_at_ms)']); ?>  <?php $__env->endSlot(); ?>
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

                    <section data-ndb-event-listeners class="ndb:mt-4 ndb:sm:mt-6">
                        <div class="ndb:flex ndb:items-baseline ndb:justify-between ndb:gap-3">
                            <h4 class="ndb:text-xs ndb:font-bold">Listener handling</h4>
                            <span
                                data-ndb-event-listener-outcome
                                class="ndb:bg-transparent ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                x-text="selectedEvent.listener_outcome_label"
                            ></span>
                        </div>
                        <p
                            class="ndb:mt-1 ndb:text-xs ndb:leading-5 ndb:text-zinc-600 ndb:dark:text-zinc-300"
                            x-text="selectedEvent.listener_summary"
                        ></p>
                        <p
                            x-show.important="selectedEvent.duplicate_registration_count > 0"
                            class="ndb:mt-1 ndb:text-xs ndb:font-bold ndb:text-amber-600 ndb:dark:text-amber-300"
                            x-text="
                                selectedEvent.duplicate_registration_count +
                                (selectedEvent.duplicate_registration_count === 1
                                    ? ' extra registration needs review.'
                                    : ' extra registrations need review.')
                            "
                        ></p>

                        <div
                            x-show.important="selectedEvent.listeners.length > 0"
                            class="ndb:mt-3 ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800"
                        >
                            <template
                                x-for="listener in selectedEvent.listeners"
                                :key="listener.name +
                                ':' +
                                (listener.source?.file ?? '') +
                                ':' +
                                (listener.source?.line ?? '')"
                            >
                                <div
                                    data-ndb-event-listener-row
                                    class="ndb:grid ndb:grid-cols-[minmax(0,1fr)_auto] ndb:gap-x-3 ndb:gap-y-1.5 ndb:bg-transparent ndb:px-0 ndb:py-3 ndb:first:pt-0"
                                >
                                    <code
                                        class="ndb:col-start-1 ndb:row-start-1 ndb:min-w-0 ndb:break-all ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:font-semibold"
                                        x-text="listener.name"
                                    ></code>
                                    <span
                                        class="ndb:col-start-2 ndb:row-start-1 ndb:justify-self-end ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                        x-text="listener.queued ? 'Queued' : 'Completed'"
                                    ></span>
                                    <span
                                        x-show.important="listener.source"
                                        class="ndb:col-start-1 ndb:row-start-2 ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                        x-text="
                                            listener.source ? listener.source.file + ':' + listener.source.line : ''
                                        "
                                    ></span>
                                    <span
                                        :class="listener.registrations > 1
                                            ? 'ndb:text-amber-600 ndb:dark:text-amber-300'
                                            : 'ndb:text-zinc-400'"
                                        class="ndb:col-start-2 ndb:row-start-2 ndb:justify-self-end ndb:text-xs ndb:font-semibold ndb:tabular-nums"
                                        x-text="
                                            listener.registrations +
                                            (listener.registrations === 1 ? ' registration' : ' registrations')
                                        "
                                    ></span>
                                </div>
                            </template>
                        </div>
                    </section>

                    <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'external-link','dataNdbEventRelatedInspector' => true,'xShow.important' => 'selectedEvent.related_inspector','@click' => 'inspector.navigateToInspector(selectedEvent.related_inspector.key)','class' => 'ndb:mt-4 ndb:sm:mt-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'external-link','data-ndb-event-related-inspector' => true,'x-show.important' => 'selectedEvent.related_inspector','@click' => 'inspector.navigateToInspector(selectedEvent.related_inspector.key)','class' => 'ndb:mt-4 ndb:sm:mt-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <span
                            x-text="
                                selectedEvent.related_inspector ? 'Open ' + selectedEvent.related_inspector.label : ''
                            "
                        ></span>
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

                    <details
                        data-ndb-event-outcome-help
                        x-show.important="selectedEvent.listeners.length > 0"
                        class="ndb:group ndb:mt-3 ndb:border-0 ndb:bg-transparent ndb:p-0 ndb:sm:mt-4"
                    >
                        <summary class="ndb:flex ndb:cursor-pointer ndb:list-none ndb:items-center ndb:gap-1.5 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-400">
                            How listener outcomes are recorded
                            <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','size' => '3','class' => 'ndb:transition ndb:group-open:rotate-180']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => '3','class' => 'ndb:transition ndb:group-open:rotate-180']); ?>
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
                        </summary>
                        <p class="ndb:mt-2 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400">
                            Completed means Laravel reached this observer after synchronous listener dispatch. Queued
                            means Laravel handed the listener to the queue. Laravel does not expose per-listener
                            duration to this observer.
                        </p>
                    </details>
                </div>
            </template>

            <template x-if="eventDetailTab === 'payload'">
                <div data-ndb-event-detail-panel="payload" class="ndb:p-3 ndb:sm:p-4">
                    <h4 class="ndb:text-xs ndb:font-bold">Payload shape</h4>

                    <template x-if="selectedEvent.payload_shape.length === 0">
                        <p class="ndb:mt-2 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400">
                            No payload arguments were exposed.
                        </p>
                    </template>

                    <dl
                        x-show.important="selectedEvent.payload_shape.length > 0"
                        class="ndb:mt-2 ndb:divide-y ndb:divide-zinc-200/90 ndb:bg-transparent ndb:dark:divide-zinc-800"
                    >
                        <template x-for="entry in selectedEvent.payload_shape" :key="entry.position">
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

                                 <?php $__env->slot('term', null, []); ?> 
                                    <span x-text="'Argument ' + entry.position"></span>
                                 <?php $__env->endSlot(); ?>
                                 <?php $__env->slot('value', null, ['class' => 'ndb:min-w-0 ndb:bg-transparent']); ?> 
                                    <code
                                        class="ndb:block ndb:break-all ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:font-semibold"
                                        x-text="entry.type"
                                    ></code>
                                    <div
                                        x-show.important="entry.fields.length > 0"
                                        class="ndb:mt-2 ndb:grid ndb:gap-1 ndb:sm:grid-cols-[4rem_minmax(0,1fr)]"
                                    >
                                        <span class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400">Fields</span>
                                        <code
                                            class="ndb:break-all ndb:bg-transparent ndb:font-mono ndb:text-xs ndb:text-zinc-600 ndb:dark:text-zinc-300"
                                            x-text="entry.fields.join(', ')"
                                        ></code>
                                    </div>
                                    <p
                                        x-show.important="entry.field_count > entry.fields.length"
                                        class="ndb:mt-1 ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                                        x-text="
                                            entry.field_count -
                                            entry.fields.length +
                                            (entry.field_count - entry.fields.length === 1
                                                ? ' more field is not shown.'
                                                : ' more fields are not shown.')
                                        "
                                    ></p>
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
                    </dl>

                    <p class="ndb:mt-3 ndb:text-xs ndb:leading-5 ndb:text-zinc-400">
                        Field names and types are shown. Payload values are not captured.
                    </p>
                </div>
            </template>

            <template x-if="eventDetailTab === 'source'">
                <div data-ndb-event-detail-panel="source" class="ndb:p-3 ndb:sm:p-4">
                    <section data-ndb-event-dispatch-sources>
                        <div class="ndb:flex ndb:items-baseline ndb:justify-between ndb:gap-3">
                            <h4 class="ndb:text-xs ndb:font-bold">Dispatch locations</h4>
                            <span
                                class="ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                                x-text="
                                    selectedEvent.dispatch_source_count === 1
                                        ? '1 application location'
                                        : selectedEvent.dispatch_source_count + ' application locations'
                                "
                            ></span>
                        </div>

                        <template x-if="selectedEvent.dispatch_sources.length === 0">
                            <p class="ndb:mt-2 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                No application dispatch location was captured. Framework-only stack frames stay hidden.
                            </p>
                        </template>

                        <div
                            x-show.important="selectedEvent.dispatch_sources.length > 0"
                            class="ndb:mt-2 ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800"
                        >
                            <template
                                x-for="(source, index) in selectedEvent.dispatch_sources"
                                :key="source.file + ':' + source.line"
                            >
                                <div class="ndb:grid ndb:min-w-0 ndb:grid-cols-[minmax(0,1fr)_auto] ndb:items-center ndb:gap-3 ndb:py-2.5">
                                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbEventCopyDispatchSource' => true,':dataNdbEventCopyDispatchSourceIndex' => 'index','copyExpression' => 'source.file + \':\' + source.line',':ariaLabel' => '\'Copy dispatch source \' + source.file + \':\' + source.line']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-event-copy-dispatch-source' => true,':data-ndb-event-copy-dispatch-source-index' => 'index','copy-expression' => 'source.file + \':\' + source.line',':aria-label' => '\'Copy dispatch source \' + source.file + \':\' + source.line']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                         <?php $__env->slot('value', null, ['x-text' => 'source.file + \':\' + source.line']); ?>  <?php $__env->endSlot(); ?>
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
                                    <span
                                        class="ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-400"
                                        x-text="source.count + (source.count === 1 ? ' dispatch' : ' dispatches')"
                                    ></span>
                                </div>
                            </template>
                        </div>

                        <p
                            data-ndb-event-dispatch-sources-omitted
                            x-show.important="selectedEvent.dispatch_source_omitted_count > 0"
                            class="ndb:mt-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                            x-text="
                                selectedEvent.dispatch_source_omitted_count +
                                (selectedEvent.dispatch_source_omitted_count === 1
                                    ? ' lower-frequency location is not shown.'
                                    : ' lower-frequency locations are not shown.')
                            "
                        ></p>
                    </section>

                    <details
                        data-ndb-event-timeline
                        x-show.important="selectedEvent.occurrence_count > 1"
                        class="ndb:group ndb:mt-4 ndb:border-0 ndb:bg-transparent ndb:p-0 ndb:sm:mt-6"
                    >
                        <summary class="ndb:flex ndb:cursor-pointer ndb:list-none ndb:items-center ndb:justify-between ndb:gap-3 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:font-bold ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500">
                            <span>Dispatch timeline</span>
                            <span class="ndb:flex ndb:items-center ndb:gap-1.5 ndb:text-xs ndb:font-semibold ndb:text-zinc-400">
                                <span
                                    x-text="
                                        selectedEvent.occurrences.length +
                                        (selectedEvent.occurrences.length === 1
                                            ? ' dispatch shown'
                                            : ' dispatches shown')
                                    "
                                ></span>
                                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','size' => '3','class' => 'ndb:transition ndb:group-open:rotate-180']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => '3','class' => 'ndb:transition ndb:group-open:rotate-180']); ?>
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
                        </summary>

                        <div class="ndb:mt-3 ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
                            <template x-for="occurrence in selectedEvent.occurrences" :key="occurrence.sequence">
                                <div class="ndb:grid ndb:grid-cols-[auto_minmax(0,1fr)_auto] ndb:items-center ndb:gap-3 ndb:bg-transparent ndb:py-2.5">
                                    <span
                                        class="ndb:text-xs ndb:font-bold ndb:tabular-nums"
                                        x-text="'#' + occurrence.sequence"
                                    ></span>
                                    <span
                                        x-show.important="occurrence.callsite"
                                        class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-400"
                                        x-text="
                                            occurrence.callsite
                                                ? occurrence.callsite.file + ':' + occurrence.callsite.line
                                                : ''
                                        "
                                    ></span>
                                    <span class="ndb:flex ndb:flex-wrap ndb:items-center ndb:justify-end ndb:gap-2">
                                        <span
                                            x-show.important="occurrence.lifecycle === 'after_response'"
                                            class="ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                        >After response</span>
                                        <span
                                            class="ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                            x-text="formatEventTime(occurrence.at_ms)"
                                        ></span>
                                    </span>
                                </div>
                            </template>
                        </div>

                        <p
                            data-ndb-event-occurrences-omitted
                            x-show.important="selectedEvent.occurrence_omitted_count > 0"
                            class="ndb:mt-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                            x-text="
                                selectedEvent.occurrence_omitted_count +
                                (selectedEvent.occurrence_omitted_count === 1
                                    ? ' middle dispatch is not shown.'
                                    : ' middle dispatches are not shown.')
                            "
                        ></p>
                    </details>
                </div>
            </template>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\event-detail.blade.php ENDPATH**/ ?>