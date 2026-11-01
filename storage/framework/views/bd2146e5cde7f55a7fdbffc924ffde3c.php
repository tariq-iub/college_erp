
<header class="ndb:relative ndb:z-40 ndb:shrink-0 ndb:overflow-visible ndb:border-b ndb:border-zinc-200/80 ndb:bg-white ndb:p-1.5 ndb:dark:border-zinc-800/80 ndb:dark:bg-zinc-950">
    <div data-ndb-header-mobile-toolbar class="ndb:flex ndb:min-w-0 ndb:items-stretch ndb:gap-1 ndb:sm:hidden">
        <?php if (isset($component)) { $__componentOriginal61ddddfc9eeab4019867c203a23fc348 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal61ddddfc9eeab4019867c203a23fc348 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-switcher','data' => ['scope' => 'header-mobile','direction' => 'below','class' => 'ndb:min-w-0 ndb:flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'header-mobile','direction' => 'below','class' => 'ndb:min-w-0 ndb:flex-1']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mobile-request-metrics','data' => ['scope' => 'header','dataNdbHeaderMobileControl' => 'metrics']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mobile-request-metrics'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'header','data-ndb-header-mobile-control' => 'metrics']); ?>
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
            data-ndb-header-mobile-control="actions"
            @click.outside="if (mobileToolbarMenu === 'header-actions') closeMobileToolbarMenu(false);"
            class="ndb:relative ndb:flex ndb:shrink-0"
        >
            <button
                type="button"
                data-ndb-header-mobile-trigger="actions"
                @click="toggleMobileToolbarMenu('header-actions', $el)"
                :aria-expanded="mobileToolbarMenu === 'header-actions'"
                aria-controls="newdebugbar-header-mobile-actions"
                aria-label="Show inspector actions"
                :class="mobileToolbarMenu === 'header-actions' ? 'ndb:text-indigo-600 ndb:dark:text-indigo-300' : ''"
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mobile-toolbar-popover','data' => ['id' => 'newdebugbar-header-mobile-actions','menu' => 'header-actions','label' => 'Inspector actions','direction' => 'below']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mobile-toolbar-popover'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'newdebugbar-header-mobile-actions','menu' => 'header-actions','label' => 'Inspector actions','direction' => 'below']); ?>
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
    </div>

    <div data-ndb-header-toolbar class="ndb:hidden ndb:items-stretch ndb:gap-1 ndb:sm:flex ndb:sm:flex-nowrap">
        <?php if (isset($component)) { $__componentOriginal61ddddfc9eeab4019867c203a23fc348 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal61ddddfc9eeab4019867c203a23fc348 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-switcher','data' => ['scope' => 'header','direction' => 'below','class' => 'ndb:w-[9.5rem] ndb:flex-none ndb:md:w-[11.5rem] ndb:lg:w-auto ndb:lg:max-w-[18.5rem]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'header','direction' => 'below','class' => 'ndb:w-[9.5rem] ndb:flex-none ndb:md:w-[11.5rem] ndb:lg:w-auto ndb:lg:max-w-[18.5rem]']); ?>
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

        <div
            data-ndb-header-facts
            class="ndb-scrollbar ndb:flex ndb:min-w-0 ndb:flex-1 ndb:gap-2 ndb:overflow-x-auto ndb:overscroll-x-contain ndb:pb-0.5 ndb:sm:order-none ndb:sm:ml-auto ndb:sm:w-auto ndb:sm:flex-none ndb:sm:gap-1 ndb:sm:overflow-visible ndb:sm:pb-0"
        >
            <?php if (isset($component)) { $__componentOriginalf8884576c1ae88acb3c4d30599b79ce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8884576c1ae88acb3c4d30599b79ce7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['dataNdbHeaderFact' => 'environment','class' => 'ndb:order-1 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-header-fact' => 'environment','class' => 'ndb:order-1 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <span
                    class="ndb:size-2 ndb:shrink-0 ndb:rounded-full"
                    :class="summary.warning ? 'ndb:bg-amber-500' : 'ndb:bg-emerald-500'"
                ></span>
                <span class="ndb:min-w-0"
                    ><span
                        class="ndb:hidden ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400 ndb:lg:block"
                        >Environment</span
                    ><span
                        data-ndb-header-environment
                        class="ndb:block ndb:max-w-24 ndb:truncate ndb:text-xs ndb:font-bold"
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['inspector' => 'request','dataNdbHeaderFact' => 'duration','class' => 'ndb:order-3 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inspector' => 'request','data-ndb-header-fact' => 'duration','class' => 'ndb:order-3 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['dataNdbHeaderFact' => 'memory','class' => 'ndb:order-4 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-header-fact' => 'memory','class' => 'ndb:order-4 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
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
                        data-ndb-header-memory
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.toolbar-button','data' => ['inspector' => 'queries','dataNdbHeaderFact' => 'queries','class' => 'ndb:order-2 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::toolbar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inspector' => 'queries','data-ndb-header-fact' => 'queries','class' => 'ndb:order-2 ndb:flex ndb:min-w-max ndb:shrink-0 ndb:sm:px-2 ndb:lg:px-2.5']); ?>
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
                        ><span data-ndb-header-query-count x-text="summary.query_count"></span
                        ><span
                            data-ndb-header-query-duration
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

        <div data-ndb-inspector-actions class="ndb:flex ndb:items-center ndb:gap-0.5">
            <div
                data-ndb-inspector-utility-actions
                role="group"
                aria-label="Tools"
                class="ndb:flex ndb:items-center ndb:gap-0.5"
            >
                <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['name' => 'search','dataNdbInspectorAction' => 'palette','@click' => 'openPalette()','class' => 'ndb:size-9 ndb:rounded-xl','ariaLabel' => 'Open command palette']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','data-ndb-inspector-action' => 'palette','@click' => 'openPalette()','class' => 'ndb:size-9 ndb:rounded-xl','aria-label' => 'Open command palette']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.theme-toggle','data' => ['scope' => 'header','direction' => 'below','dataNdbInspectorAction' => 'theme']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::theme-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'header','direction' => 'below','data-ndb-inspector-action' => 'theme']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.window-controls','data' => ['dataNdbWindowControls' => 'expanded']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::window-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-window-controls' => 'expanded']); ?>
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
</header>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/livewire/inspector-header.blade.php ENDPATH**/ ?>