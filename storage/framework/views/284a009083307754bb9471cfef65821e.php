<section
    data-ndb-livewire-trace
    x-data="livewireTraceHelp()"
    x-id="['newdebugbar-livewire-phase-trigger', 'newdebugbar-livewire-phase-help']"
    x-init="
        $watch('livewireSelectedActivityId', () => closePhaseHelp());
        $watch('livewireDetailOpen', () => closePhaseHelp());
    "
    x-effect="if (paletteOpen || selected !== 'livewire' || ! inspectorOpen || ! barVisible) closePhaseHelp();"
    @keydown.escape.window.capture="
        if (phaseHelpIndex !== null) {
            $event.preventDefault();
            $event.stopPropagation();
            closePhaseHelp();
        }
    "
>
    <ol aria-label="Livewire update timeline" class="ndb:m-0 ndb:list-none ndb:p-0">
        <template
            x-for="(group, groupIndex) in livewireActivityPhaseGroups(selectedLivewireActivity)"
            :key="`${selectedLivewireActivity.id}-${group.start}`"
        >
            <li
                :data-ndb-livewire-phase-group="group.kind"
                class="ndb:grid ndb:grid-cols-[2rem_minmax(0,1fr)] ndb:gap-x-3 ndb:border-0 ndb:bg-transparent ndb:p-0 ndb:text-sm ndb:text-zinc-900 ndb:dark:text-zinc-100"
                :class="groupIndex < livewireActivityPhaseGroups(selectedLivewireActivity).length - 1
                    ? 'ndb:pb-8 ndb:sm:pb-10'
                    : ''"
            >
                <div aria-hidden="true" class="ndb:relative ndb:row-span-2">
                    <span
                        data-ndb-livewire-phase-connector
                        x-show.important="groupIndex < livewireActivityPhaseGroups(selectedLivewireActivity).length - 1"
                        class="ndb:absolute ndb:top-4 ndb:-bottom-12 ndb:left-1/2 ndb:w-px ndb:-translate-x-1/2 ndb:border-0 ndb:bg-zinc-200 ndb:p-0 ndb:sm:-bottom-14 ndb:dark:bg-zinc-800"
                    ></span>
                    <span
                        data-ndb-livewire-phase-node
                        class="ndb:relative ndb:z-10 ndb:grid ndb:size-8 ndb:place-items-center ndb:rounded-full ndb:border-0 ndb:bg-zinc-100 ndb:p-0 ndb:text-zinc-500 ndb:ring-4 ndb:ring-white ndb:dark:bg-zinc-900 ndb:dark:text-zinc-400 ndb:dark:ring-zinc-950"
                    >
                        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'monitor','size' => '4','xShow.important' => 'group.kind !== \'server\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'monitor','size' => '4','x-show.important' => 'group.kind !== \'server\'']); ?>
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
                        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'server','size' => '4','xShow.important' => 'group.kind === \'server\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'server','size' => '4','x-show.important' => 'group.kind === \'server\'']); ?>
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
                </div>
                <div class="ndb:flex ndb:min-h-8 ndb:items-center">
                    <h4 class="ndb:text-sm ndb:font-semibold ndb:leading-5" x-text="group.label"></h4>
                </div>
                <div class="ndb:col-start-2 ndb:mt-1">
                    <p
                        x-show.important="group.kind === 'server'"
                        class="ndb:max-w-sm ndb:text-sm ndb:leading-6 ndb:text-zinc-600 ndb:dark:text-zinc-300"
                    >
                        Processes the update and builds the response.
                    </p>
                    <ol x-show.important="group.steps.length > 0" class="ndb:m-0 ndb:list-none ndb:p-0">
                        <template
                            x-for="{ phase, index } in group.steps"
                            :key="`${selectedLivewireActivity.id}-${index}`"
                        >
                            <li
                                :data-ndb-livewire-phase="phase.name"
                                class="ndb:m-0 ndb:border-0 ndb:bg-transparent ndb:px-0 ndb:py-2 ndb:text-sm ndb:text-zinc-600 ndb:dark:text-zinc-300"
                            >
                                <div class="ndb:flex ndb:min-w-0 ndb:items-center ndb:gap-1">
                                    <span
                                        data-ndb-livewire-phase-name
                                        class="ndb:min-w-0 ndb:text-sm ndb:leading-5"
                                        x-text="livewirePhaseLabel(phase.name)"
                                    ></span>
                                    <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['dataNdbLivewirePhaseTrigger' => true,':id' => '$id(\'newdebugbar-livewire-phase-trigger\', index)',':ariaLabel' => '`Explain ${livewirePhaseLabel(phase.name)}`',':ariaExpanded' => 'phaseHelpIndex === index',':ariaDescribedby' => 'phaseHelpIndex === index ? $id(\'newdebugbar-livewire-phase-help\') : null','@pointerenter' => 'if ($event.pointerType !== \'touch\') showPhaseHelp(index, $el);','@pointerleave' => 'leavePhaseHelp()','@focus' => 'showPhaseHelp(index, $el)','@blur' => 'leavePhaseHelp()','@keydown.tab' => 'closePhaseHelp()','@click.stop' => 'togglePhaseHelp(index, $el)','class' => 'ndb:-my-2.5 ndb:size-10 ndb:shrink-0 ndb:rounded-lg ndb:sm:-my-1 ndb:sm:size-7','colorOnly' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-livewire-phase-trigger' => true,':id' => '$id(\'newdebugbar-livewire-phase-trigger\', index)',':aria-label' => '`Explain ${livewirePhaseLabel(phase.name)}`',':aria-expanded' => 'phaseHelpIndex === index',':aria-describedby' => 'phaseHelpIndex === index ? $id(\'newdebugbar-livewire-phase-help\') : null','@pointerenter' => 'if ($event.pointerType !== \'touch\') showPhaseHelp(index, $el);','@pointerleave' => 'leavePhaseHelp()','@focus' => 'showPhaseHelp(index, $el)','@blur' => 'leavePhaseHelp()','@keydown.tab' => 'closePhaseHelp()','@click.stop' => 'togglePhaseHelp(index, $el)','class' => 'ndb:-my-2.5 ndb:size-10 ndb:shrink-0 ndb:rounded-lg ndb:sm:-my-1 ndb:sm:size-7','color-only' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'info','size' => '3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'info','size' => '3.5']); ?>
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
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal554d63076cdc25215488ae19f820a1c3)): ?>
<?php $attributes = $__attributesOriginal554d63076cdc25215488ae19f820a1c3; ?>
<?php unset($__attributesOriginal554d63076cdc25215488ae19f820a1c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal554d63076cdc25215488ae19f820a1c3)): ?>
<?php $component = $__componentOriginal554d63076cdc25215488ae19f820a1c3; ?>
<?php unset($__componentOriginal554d63076cdc25215488ae19f820a1c3); ?>
<?php endif; ?>
                                </div>
                                <span
                                    data-ndb-livewire-phase-time
                                    class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:leading-4 ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                    x-text="
                                        `+${formatDuration(Math.max(0, phase.at - selectedLivewireActivity.startedAt))}`
                                    "
                                ></span>
                            </li>
                        </template>
                    </ol>
                </div>
            </li>
        </template>
    </ol>

    <template x-if="phaseHelpIndex !== null">
        <template x-teleport="#newdebugbar">
            
            <?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['anchored' => true,'xAnchor.bottomStart.fixed' => 'phaseHelpTrigger','dataNdbLivewirePhaseHelp' => true,':id' => '$id(\'newdebugbar-livewire-phase-help\')',':style' => '{ visibility: $anchor.x !== 0 || $anchor.y !== 0 ? \'visible\' : \'hidden\' }','role' => 'tooltip','@pointerenter' => 'holdPhaseHelp()','@pointerleave' => 'leavePhaseHelp()','@click.outside' => 'closePhaseHelp()','widthClass' => 'ndb:w-[min(18rem,calc(100vw-2rem))]','surfaceClass' => 'ndb:px-3 ndb:py-2.5','arrowClass' => 'ndb:hidden','class' => 'ndb:pointer-events-auto ndb:border-0 ndb:bg-transparent ndb:px-0 ndb:py-1 ndb:text-xs ndb:text-zinc-900 ndb:dark:text-zinc-100']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['anchored' => true,'x-anchor.bottom-start.fixed' => 'phaseHelpTrigger','data-ndb-livewire-phase-help' => true,':id' => '$id(\'newdebugbar-livewire-phase-help\')',':style' => '{ visibility: $anchor.x !== 0 || $anchor.y !== 0 ? \'visible\' : \'hidden\' }','role' => 'tooltip','@pointerenter' => 'holdPhaseHelp()','@pointerleave' => 'leavePhaseHelp()','@click.outside' => 'closePhaseHelp()','width-class' => 'ndb:w-[min(18rem,calc(100vw-2rem))]','surface-class' => 'ndb:px-3 ndb:py-2.5','arrow-class' => 'ndb:hidden','class' => 'ndb:pointer-events-auto ndb:border-0 ndb:bg-transparent ndb:px-0 ndb:py-1 ndb:text-xs ndb:text-zinc-900 ndb:dark:text-zinc-100']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <p
                    class="ndb:text-xs ndb:leading-5"
                    x-text="livewirePhaseDescription(selectedLivewireActivity.phases[phaseHelpIndex]?.name)"
                ></p>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal72ced61348f4681cb010adcbbba38b66)): ?>
<?php $attributes = $__attributesOriginal72ced61348f4681cb010adcbbba38b66; ?>
<?php unset($__attributesOriginal72ced61348f4681cb010adcbbba38b66); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal72ced61348f4681cb010adcbbba38b66)): ?>
<?php $component = $__componentOriginal72ced61348f4681cb010adcbbba38b66; ?>
<?php unset($__componentOriginal72ced61348f4681cb010adcbbba38b66); ?>
<?php endif; ?>
        </template>
    </template>
</section>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\livewire\activity-trace.blade.php ENDPATH**/ ?>