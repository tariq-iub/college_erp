
<div
    x-cloak
    x-show.important="barVisible && ! inspectorOpen"
    x-transition.opacity.duration.150ms
    role="toolbar"
    aria-label="Debug toolbar"
    aria-describedby="newdebugbar-toolbar-drag-hint"
    data-ndb-toolbar-shell
    :data-ndb-placement="toolbarPlacement"
    :data-ndb-preferred-placement="toolbarPreferredPlacement"
    :data-ndb-dragging="toolbarDragging"
    :data-ndb-drag-target="toolbarDragTarget"
    :data-ndb-rebasing="toolbarRebasing"
    :data-ndb-snapping="toolbarSnapping"
    :data-ndb-form="toolbarIsCorner ? 'corner' : 'center'"
    :style="{
        '--ndb-toolbar-drag-x': toolbarDragOffsetX + 'px',
        '--ndb-toolbar-drag-y': toolbarDragOffsetY + 'px',
    }"
    :class="[
        toolbarIsTop ? 'ndb:top-3' : 'ndb:bottom-3',
        toolbarIsLeft ? 'ndb:left-3' : toolbarIsRight ? 'ndb:right-3' : 'ndb:left-1/2 ndb:-translate-x-1/2',
        toolbarIsCorner
            ? 'ndb:h-14 ndb:w-[196px] ndb:gap-1 ndb:rounded-[18px] ndb:border-white/70 ndb:bg-white/80 ndb:p-1.5 ndb:shadow-[0_18px_60px_-18px_rgba(24,24,27,0.4)] ndb:backdrop-blur-xl ndb:backdrop-brightness-110 ndb:backdrop-saturate-125 ndb:dark:border-white/10 ndb:dark:bg-zinc-950/90 ndb:dark:shadow-[0_18px_60px_-18px_rgba(0,0,0,0.8)] ndb:dark:backdrop-brightness-75 ndb:dark:backdrop-saturate-100'
            : 'ndb:w-[calc(100vw-24px)] ndb:max-w-[calc(100vw-24px)] ndb:gap-1 ndb:rounded-[18px] ndb:border-white/70 ndb:bg-white/80 ndb:py-1.5 ndb:pl-1.5 ndb:pr-1.5 ndb:shadow-[0_18px_60px_-18px_rgba(24,24,27,0.4)] ndb:backdrop-blur-xl ndb:backdrop-brightness-110 ndb:backdrop-saturate-125 ndb:sm:max-w-5xl ndb:sm:pr-3 ndb:dark:border-white/10 ndb:dark:bg-zinc-950/90 ndb:dark:shadow-[0_18px_60px_-18px_rgba(0,0,0,0.8)] ndb:dark:backdrop-brightness-75 ndb:dark:backdrop-saturate-100',
    ]"
    @pointerdown="startToolbarDrag($event)"
    @pointermove.window="moveToolbarDrag($event)"
    @pointerup.window="endToolbarDrag($event)"
    @pointercancel.window="cancelToolbarDrag($event)"
    @click.capture="consumeToolbarClick($event)"
    @dragstart.prevent
    @transitionend.self="if ($event.propertyName === 'transform') finishToolbarSnap();"
    class="ndb-toolbar-draggable ndb:pointer-events-auto ndb:fixed ndb:flex ndb:items-stretch ndb:border"
>
    <div
        x-cloak
        x-show.important="! toolbarIsCorner"
        data-ndb-center-toolbar
        class="ndb:flex ndb:min-w-0 ndb:flex-1 ndb:items-stretch ndb:gap-1"
    >
        <?php if (isset($component)) { $__componentOriginal61ddddfc9eeab4019867c203a23fc348 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal61ddddfc9eeab4019867c203a23fc348 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-switcher','data' => ['scope' => 'toolbar','class' => 'ndb:min-w-0 ndb:flex-1 ndb:sm:w-[9.5rem] ndb:sm:flex-none ndb:md:w-[11.5rem] ndb:lg:w-auto ndb:lg:max-w-[18.5rem]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'toolbar','class' => 'ndb:min-w-0 ndb:flex-1 ndb:sm:w-[9.5rem] ndb:sm:flex-none ndb:md:w-[11.5rem] ndb:lg:w-auto ndb:lg:max-w-[18.5rem]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal61ddddfc9eeab4019867c203a23fc348)): ?>
<?php $attributes = $__attributesOriginal61ddddfc9eeab4019867c203a23fc348; ?>
<?php unset($__attributesOriginal61ddddfc9eeab4019867c203a23fc348); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal61ddddfc9eeab4019867c203a23fc348)): ?>
<?php $component = $__componentOriginal61ddddfc9eeab4019867c203a23fc348; ?>
<?php unset($__componentOriginal61ddddfc9eeab4019867c203a23fc348); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginalbe54903efddf2f1a5b2634e65ca56611 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe54903efddf2f1a5b2634e65ca56611 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mobile-request-metrics','data' => ['scope' => 'toolbar','dataNdbMobileToolbarControl' => 'metrics','class' => 'ndb:sm:hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mobile-request-metrics'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'toolbar','data-ndb-mobile-toolbar-control' => 'metrics','class' => 'ndb:sm:hidden']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe54903efddf2f1a5b2634e65ca56611)): ?>
<?php $attributes = $__attributesOriginalbe54903efddf2f1a5b2634e65ca56611; ?>
<?php unset($__attributesOriginalbe54903efddf2f1a5b2634e65ca56611); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe54903efddf2f1a5b2634e65ca56611)): ?>
<?php $component = $__componentOriginalbe54903efddf2f1a5b2634e65ca56611; ?>
<?php unset($__componentOriginalbe54903efddf2f1a5b2634e65ca56611); ?>
<?php endif; ?>

        <div
            data-ndb-toolbar-facts
            class="ndb-toolbar-facts ndb:hidden ndb:min-w-0 ndb:flex-1 ndb:items-stretch ndb:gap-1 ndb:sm:ml-auto ndb:sm:flex ndb:sm:flex-none"
        >
            <?php if (isset($component)) { $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['dataNdbToolbar' => 'environment','class' => 'ndb:order-1 ndb:hidden ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:md:flex ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-toolbar' => 'environment','class' => 'ndb:order-1 ndb:hidden ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:md:flex ndb:lg:px-2.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <span
                    class="ndb:size-2 ndb:shrink-0 ndb:rounded-full"
                    :class="summary.warning ? 'ndb:bg-amber-500' : 'ndb:bg-emerald-500'"
                ></span>
                <span
                    ><span
                        class="ndb:hidden ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400 ndb:lg:block"
                        >Environment</span
                    ><span
                        class="ndb:block ndb:max-w-24 ndb:truncate ndb:text-xs ndb:font-bold ndb:sm:text-xs"
                        x-text="summary.environment"
                    ></span
                ></span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $attributes = $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $component = $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['inspector' => 'request','dataNdbToolbar' => 'duration','class' => 'ndb:order-3 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inspector' => 'request','data-ndb-toolbar' => 'duration','class' => 'ndb:order-3 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'clock','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']); ?>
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
                <span
                    ><span
                        class="ndb:hidden ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400 ndb:lg:block"
                        >Duration</span
                    ><span
                        class="ndb:block ndb:whitespace-nowrap ndb:text-xs ndb:font-bold ndb:tabular-nums"
                        x-text="summary.duration_label"
                    ></span
                ></span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $attributes = $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $component = $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['dataNdbToolbar' => 'memory','class' => 'ndb:order-4 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-toolbar' => 'memory','class' => 'ndb:order-4 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'memory','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'memory','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']); ?>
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
                <span
                    ><span
                        class="ndb:hidden ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400 ndb:lg:block"
                        >Peak</span
                    ><span
                        class="ndb:block ndb:whitespace-nowrap ndb:text-xs ndb:font-bold ndb:tabular-nums"
                        x-text="summary.peak_memory_mb + ' MB'"
                    ></span
                ></span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $attributes = $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $component = $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['inspector' => 'queries','dataNdbToolbar' => 'queries','class' => 'ndb:order-2 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inspector' => 'queries','data-ndb-toolbar' => 'queries','class' => 'ndb:order-2 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'database','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'database','class' => 'ndb:size-3.5 ndb:shrink-0 ndb:text-indigo-500 ndb:dark:text-indigo-400']); ?>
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
                <span
                    ><span
                        class="ndb:hidden ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400 ndb:lg:block"
                        >Queries</span
                    ><span
                        class="ndb:flex ndb:items-center ndb:gap-1.5 ndb:whitespace-nowrap ndb:text-xs ndb:font-bold ndb:tabular-nums"
                        ><span x-text="summary.query_count"></span
                        ><span
                            class="ndb:hidden ndb:font-medium ndb:text-zinc-400 ndb:lg:inline"
                            x-text="summary.query_time_label"
                        ></span></span
                ></span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $attributes = $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7)): ?>
<?php $component = $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7; ?>
<?php unset($__componentOriginalf8884576c1ae88acb3c4d30599b79ce7); ?>
<?php endif; ?>
        </div>

        <div
            data-ndb-mobile-toolbar-control="actions"
            @click.outside="if (mobileToolbarMenu === 'actions') closeMobileToolbarMenu(false);"
            class="ndb:relative ndb:flex ndb:shrink-0 ndb:sm:hidden"
        >
            <button
                type="button"
                data-ndb-mobile-toolbar-trigger="actions"
                @click="toggleMobileToolbarMenu('actions', $el)"
                :aria-expanded="mobileToolbarMenu === 'actions'"
                aria-controls="newdebugbar-mobile-actions"
                aria-label="Show debug bar actions"
                :class="mobileToolbarMenu === 'actions' ? 'ndb:text-indigo-600 ndb:dark:text-indigo-300' : ''"
                class="ndb:inline-flex ndb:size-11 ndb:items-center ndb:justify-center ndb:text-zinc-700 ndb:transition-colors ndb:hover:text-indigo-600 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-300 ndb:dark:hover:text-indigo-300"
            >
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'ellipsis','class' => 'ndb:size-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'ellipsis','class' => 'ndb:size-5']); ?>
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
            </button>

            <?php if (isset($component)) { $__componentOriginal7570b8b81124011bb2944ce24daf28e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7570b8b81124011bb2944ce24daf28e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mobile-toolbar-popover','data' => ['id' => 'newdebugbar-mobile-actions','menu' => 'actions','label' => 'Debug bar actions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mobile-toolbar-popover'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'newdebugbar-mobile-actions','menu' => 'actions','label' => 'Debug bar actions']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7570b8b81124011bb2944ce24daf28e0)): ?>
<?php $attributes = $__attributesOriginal7570b8b81124011bb2944ce24daf28e0; ?>
<?php unset($__attributesOriginal7570b8b81124011bb2944ce24daf28e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7570b8b81124011bb2944ce24daf28e0)): ?>
<?php $component = $__componentOriginal7570b8b81124011bb2944ce24daf28e0; ?>
<?php unset($__componentOriginal7570b8b81124011bb2944ce24daf28e0); ?>
<?php endif; ?>
        </div>

        <div data-ndb-toolbar-actions class="ndb:hidden ndb:shrink-0 ndb:items-center ndb:gap-0.5 ndb:sm:flex">
            <div
                data-ndb-toolbar-utility-actions
                role="group"
                aria-label="Tools"
                class="ndb:flex ndb:items-center ndb:gap-0.5"
            >
                <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['name' => 'search','darkSurface' => true,'dataNdbToolbar' => 'palette','@click' => 'openPalette()','class' => 'ndb:size-9 ndb:rounded-xl','ariaLabel' => 'Open command palette','title' => 'Command palette (Command or Control + Shift + P)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','dark-surface' => true,'data-ndb-toolbar' => 'palette','@click' => 'openPalette()','class' => 'ndb:size-9 ndb:rounded-xl','aria-label' => 'Open command palette','title' => 'Command palette (Command or Control + Shift + P)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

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
                <?php if (isset($component)) { $__componentOriginalce8fe96b32e15382e79e4b8021e44624 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce8fe96b32e15382e79e4b8021e44624 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.theme-toggle','data' => ['scope' => 'toolbar','darkSurface' => true,'dataNdbToolbarAction' => 'theme']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::theme-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'toolbar','dark-surface' => true,'data-ndb-toolbar-action' => 'theme']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce8fe96b32e15382e79e4b8021e44624)): ?>
<?php $attributes = $__attributesOriginalce8fe96b32e15382e79e4b8021e44624; ?>
<?php unset($__attributesOriginalce8fe96b32e15382e79e4b8021e44624); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce8fe96b32e15382e79e4b8021e44624)): ?>
<?php $component = $__componentOriginalce8fe96b32e15382e79e4b8021e44624; ?>
<?php unset($__componentOriginalce8fe96b32e15382e79e4b8021e44624); ?>
<?php endif; ?>
            </div>
            <?php if (isset($component)) { $__componentOriginal47dcf63769bdbf8b08a4ed9256818157 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal47dcf63769bdbf8b08a4ed9256818157 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.window-controls','data' => ['dataNdbWindowControls' => 'compact','darkSurface' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::window-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-window-controls' => 'compact','dark-surface' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal47dcf63769bdbf8b08a4ed9256818157)): ?>
<?php $attributes = $__attributesOriginal47dcf63769bdbf8b08a4ed9256818157; ?>
<?php unset($__attributesOriginal47dcf63769bdbf8b08a4ed9256818157); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal47dcf63769bdbf8b08a4ed9256818157)): ?>
<?php $component = $__componentOriginal47dcf63769bdbf8b08a4ed9256818157; ?>
<?php unset($__componentOriginal47dcf63769bdbf8b08a4ed9256818157); ?>
<?php endif; ?>
        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal5b0b6f016d5c4d323d5cef4fc689da4b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b0b6f016d5c4d323d5cef4fc689da4b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.corner-toolbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::corner-toolbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b0b6f016d5c4d323d5cef4fc689da4b)): ?>
<?php $attributes = $__attributesOriginal5b0b6f016d5c4d323d5cef4fc689da4b; ?>
<?php unset($__attributesOriginal5b0b6f016d5c4d323d5cef4fc689da4b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b0b6f016d5c4d323d5cef4fc689da4b)): ?>
<?php $component = $__componentOriginal5b0b6f016d5c4d323d5cef4fc689da4b; ?>
<?php unset($__componentOriginal5b0b6f016d5c4d323d5cef4fc689da4b); ?>
<?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/livewire/toolbar.blade.php ENDPATH**/ ?>