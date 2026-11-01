
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'scope',
    'direction' => 'dynamic',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'scope',
    'direction' => 'dynamic',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    data-ndb-request-switcher="<?php echo e($scope); ?>"
    @click.outside="if (requestPickerScope === <?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?>) closeRequestPicker(false)"
    <?php echo e($attributes->class('ndb:relative ndb:flex ndb:min-w-0 ndb:self-stretch')); ?>

>
    <div
        data-ndb-request-control
        class="ndb:flex ndb:min-w-0 ndb:flex-1 ndb:overflow-visible ndb:rounded-xl ndb:border ndb:border-zinc-200/80 ndb:bg-white/35 ndb:transition-colors ndb:dark:border-white/10 ndb:dark:bg-white/5"
        :class="requestPickerScope === <?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?> ? 'ndb:bg-zinc-100 ndb:dark:bg-white/10' : ''"
    >
        <button
            type="button"
            <?php if($scope === 'toolbar'): ?> data-ndb-toolbar="request" <?php endif; ?>
            <?php if($scope === 'corner'): ?> data-ndb-corner-request <?php endif; ?>
            <?php if($scope === 'header-mobile'): ?> data-ndb-header-mobile-request <?php endif; ?>
            <?php if($scope === 'header'): ?> data-ndb-header-request <?php endif; ?>
            @click="openRequestInspector($el)"
            aria-label="Open current request in Requests"
            class="ndb:flex ndb:min-w-0 ndb:flex-1 ndb:items-center ndb:gap-1 ndb:rounded-l-xl ndb:py-1.5 ndb:pl-1.5 ndb:pr-1.5 ndb:text-left ndb:transition-colors ndb:hover:bg-zinc-100 ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:min-[360px]:gap-2 ndb:min-[360px]:pl-2.5 ndb:min-[360px]:pr-4 ndb:dark:hover:bg-white/10"
        >
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($scope === 'corner'): ?>
                <span class="ndb:min-w-0 ndb:flex-1">
                    <span class="ndb:flex ndb:min-w-0 ndb:items-baseline ndb:gap-1.5">
                        <span
                            data-ndb-request-method="corner"
                            class="ndb:shrink-0 ndb:text-xs ndb:font-bold ndb:uppercase ndb:tracking-wider ndb:text-zinc-500 ndb:dark:text-zinc-400"
                            x-text="summary.method"
                        ></span>
                        <span
                            data-ndb-corner-request-path
                            class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-semibold"
                            :title="summary.path"
                            x-text="summary.path"
                        ></span>
                    </span>
                    <span class="ndb:flex ndb:items-center ndb:gap-1.5 ndb:whitespace-nowrap ndb:text-xs ndb:font-medium ndb:text-zinc-400">
                        <span
                            data-ndb-corner-request-status
                            :class="requestStatusClass(summary.status)"
                            x-text="summary.status"
                        ></span>
                        <span
                            class="ndb:hidden ndb:font-semibold ndb:text-zinc-500 ndb:lg:inline ndb:dark:text-zinc-300"
                            x-show="summary.response_size"
                            x-text="summary.response_size"
                        ></span>
                    </span>
                </span>
            <?php else: ?>
                <span
                    data-ndb-request-method="<?php echo e($scope); ?>"
                    class="ndb:flex ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-md ndb:bg-indigo-100/60 ndb:px-1.5 ndb:py-0.5 ndb:text-xs ndb:font-bold ndb:uppercase ndb:tracking-wide ndb:text-indigo-700 ndb:dark:bg-white/10 ndb:dark:text-white"
                    x-text="summary.method"
                ></span>
                <span class="ndb:min-w-0">
                    <span
                        <?php if($scope === 'toolbar'): ?> data-ndb-toolbar-request-path <?php endif; ?>
                        <?php if($scope === 'header-mobile'): ?> data-ndb-header-mobile-request-path <?php endif; ?>
                        class="ndb:block ndb:truncate ndb:text-xs ndb:font-semibold"
                        :title="summary.path"
                        x-text="summary.path"
                    ></span>
                    <span
                        class="ndb:flex ndb:items-center ndb:gap-1.5 ndb:whitespace-nowrap ndb:text-xs ndb:font-medium ndb:text-zinc-400"
                        ><span
                            <?php if($scope === 'toolbar'): ?> data-ndb-toolbar-status <?php endif; ?>
                            <?php if($scope === 'header-mobile'): ?> data-ndb-header-mobile-status <?php endif; ?>
                            <?php if($scope === 'header'): ?> data-ndb-header-status <?php endif; ?>
                            :class="requestStatusClass(summary.status)"
                            x-text="summary.status"
                        ></span
                        ><span
                            <?php if($scope === 'toolbar'): ?> data-ndb-toolbar-response-size <?php endif; ?>
                            <?php if($scope === 'header'): ?> data-ndb-header-response-size <?php endif; ?>
                            class="ndb:hidden ndb:font-semibold ndb:text-zinc-500 ndb:lg:inline ndb:dark:text-zinc-300"
                            x-show="summary.response_size"
                            x-text="summary.response_size"
                        ></span
                    ></span>
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </button>

        <button
            type="button"
            data-ndb-request-picker-trigger="<?php echo e($scope); ?>"
            @click.stop="toggleRequestPicker(<?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?>, $el)"
            :aria-expanded="requestPickerScope === <?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?>"
            :disabled="! hasOtherRequests"
            aria-controls="newdebugbar-request-list-<?php echo e($scope); ?>"
            aria-haspopup="listbox"
            :aria-label="requestPickerButtonLabel"
            :title="requestPickerButtonLabel"
            class="ndb:relative ndb:flex ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-r-xl ndb:border-l ndb:border-zinc-200/80 ndb:px-0.5 ndb:text-zinc-400 ndb:transition-colors ndb:hover:bg-zinc-100 ndb:hover:text-zinc-700 ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:disabled:cursor-default ndb:disabled:text-zinc-300 ndb:disabled:hover:bg-transparent ndb:dark:border-white/10 ndb:dark:hover:bg-white/10 ndb:dark:hover:text-zinc-200 ndb:dark:disabled:text-zinc-700 ndb:dark:disabled:hover:bg-transparent"
        >
            <span
                class="ndb:flex ndb:transition-transform ndb:motion-reduce:transition-none"
                :class="requestPickerScope === <?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?> ? 'ndb:rotate-180' : ''"
            >
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','class' => 'ndb:size-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','class' => 'ndb:size-3.5']); ?>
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
            <span
                x-cloak
                x-show.important="unreadRequestCount > 0"
                x-text="requestBadgeCount"
                data-ndb-request-badge="<?php echo e($scope); ?>"
                aria-hidden="true"
                class="ndb:absolute ndb:-top-1.5 ndb:-right-1.5 ndb:flex ndb:h-4 ndb:min-w-4 ndb:items-center ndb:justify-center ndb:rounded-full ndb:bg-indigo-600 ndb:px-1 ndb:text-xs ndb:font-bold ndb:leading-none ndb:text-white ndb:tabular-nums ndb:dark:bg-indigo-600 ndb:dark:text-white"
            ></span>
        </button>
    </div>

    <?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['id' => 'newdebugbar-request-list-'.e($scope).'','xCloak' => true,'xShow.important' => 'requestPickerScope === \''.e($scope).'\'','xTransition:enter' => 'ndb:transition ndb:duration-150 ndb:ease-out ndb:motion-reduce:transition-none','xTransition:enterStart' => 'ndb:scale-95 ndb:opacity-0','xTransition:enterEnd' => 'ndb:scale-100 ndb:opacity-100','xTransition:leave' => 'ndb:transition ndb:duration-100 ndb:ease-in ndb:motion-reduce:transition-none','xTransition:leaveStart' => 'ndb:scale-100 ndb:opacity-100','xTransition:leaveEnd' => 'ndb:scale-95 ndb:opacity-0','dataNdbRequestPopover' => ''.e($scope).'',':style' => '{ \'--ndb-request-arrow-left\': requestPickerArrowLeft + \'px\' }','direction' => $direction,'align' => $scope === 'corner' ? 'dynamic' : 'left','widthClass' => 'ndb:w-[calc(100vw-1.5rem)] ndb:max-w-sm','surfaceClass' => 'ndb:p-0','arrowClass' => 'ndb:left-[var(--ndb-request-arrow-left)]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'newdebugbar-request-list-'.e($scope).'','x-cloak' => true,'x-show.important' => 'requestPickerScope === \''.e($scope).'\'','x-transition:enter' => 'ndb:transition ndb:duration-150 ndb:ease-out ndb:motion-reduce:transition-none','x-transition:enter-start' => 'ndb:scale-95 ndb:opacity-0','x-transition:enter-end' => 'ndb:scale-100 ndb:opacity-100','x-transition:leave' => 'ndb:transition ndb:duration-100 ndb:ease-in ndb:motion-reduce:transition-none','x-transition:leave-start' => 'ndb:scale-100 ndb:opacity-100','x-transition:leave-end' => 'ndb:scale-95 ndb:opacity-0','data-ndb-request-popover' => ''.e($scope).'',':style' => '{ \'--ndb-request-arrow-left\': requestPickerArrowLeft + \'px\' }','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'align' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scope === 'corner' ? 'dynamic' : 'left'),'width-class' => 'ndb:w-[calc(100vw-1.5rem)] ndb:max-w-sm','surface-class' => 'ndb:p-0','arrow-class' => 'ndb:left-[var(--ndb-request-arrow-left)]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div
            data-ndb-request-popover-heading
            class="ndb:border-b ndb:border-zinc-200/80 ndb:px-3 ndb:py-2.5 ndb:dark:border-zinc-800"
        >
            <span class="ndb:text-xs ndb:font-bold">Requests</span>
        </div>

        <div
            role="listbox"
            aria-label="Recent requests"
            @keydown.escape.stop.prevent="closeRequestPicker()"
            @keydown.arrow-down.prevent="moveRequestPicker(1, $event.currentTarget)"
            @keydown.arrow-up.prevent="moveRequestPicker(-1, $event.currentTarget)"
            @keydown.home.prevent="focusRequestPickerEdge('start', $event.currentTarget)"
            @keydown.end.prevent="focusRequestPickerEdge('end', $event.currentTarget)"
            class="ndb-scrollbar ndb:max-h-[min(24rem,60vh)] ndb:overflow-y-auto ndb:p-1.5"
        >
            <div
                role="group"
                aria-labelledby="newdebugbar-current-request-<?php echo e($scope); ?>"
                data-ndb-request-group="current"
            >
                <p
                    id="newdebugbar-current-request-<?php echo e($scope); ?>"
                    class="ndb:px-2.5 ndb:pt-1 ndb:pb-1 ndb:text-xs ndb:font-bold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400"
                >
                    Current request
                </p>
                <template
                    x-for="request in currentRequestProfile ? [currentRequestProfile] : []"
                    :key="<?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?> + '-current-' + request.id"
                >
                    <?php if (isset($component)) { $__componentOriginal84623d1b9c61b378452c0b0003e313e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal84623d1b9c61b378452c0b0003e313e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-option','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-option'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal84623d1b9c61b378452c0b0003e313e3)): ?>
<?php $attributes = $__attributesOriginal84623d1b9c61b378452c0b0003e313e3; ?>
<?php unset($__attributesOriginal84623d1b9c61b378452c0b0003e313e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal84623d1b9c61b378452c0b0003e313e3)): ?>
<?php $component = $__componentOriginal84623d1b9c61b378452c0b0003e313e3; ?>
<?php unset($__componentOriginal84623d1b9c61b378452c0b0003e313e3); ?>
<?php endif; ?>
                </template>
            </div>

            <div
                role="group"
                aria-labelledby="newdebugbar-later-requests-<?php echo e($scope); ?>"
                data-ndb-request-group="later"
                class="ndb:mt-1 ndb:pt-1"
            >
                <p
                    id="newdebugbar-later-requests-<?php echo e($scope); ?>"
                    class="ndb:px-2.5 ndb:py-1 ndb:text-xs ndb:font-bold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400"
                >
                    Later requests
                </p>
                <template x-for="request in laterRequestProfiles" :key="<?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?> + '-later-' + request.id">
                    <?php if (isset($component)) { $__componentOriginal84623d1b9c61b378452c0b0003e313e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal84623d1b9c61b378452c0b0003e313e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-option','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-option'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal84623d1b9c61b378452c0b0003e313e3)): ?>
<?php $attributes = $__attributesOriginal84623d1b9c61b378452c0b0003e313e3; ?>
<?php unset($__attributesOriginal84623d1b9c61b378452c0b0003e313e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal84623d1b9c61b378452c0b0003e313e3)): ?>
<?php $component = $__componentOriginal84623d1b9c61b378452c0b0003e313e3; ?>
<?php unset($__componentOriginal84623d1b9c61b378452c0b0003e313e3); ?>
<?php endif; ?>
                </template>
            </div>
        </div>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/request-switcher.blade.php ENDPATH**/ ?>