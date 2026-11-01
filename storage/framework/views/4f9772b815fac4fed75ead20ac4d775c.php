
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['middleware']));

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

foreach (array_filter((['middleware']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    data-ndb-request-middleware
    x-data="{ middlewareOpen: false }"
    x-id="['newdebugbar-request-middleware-trigger', 'newdebugbar-request-middleware-popover']"
    x-effect="
        if (middlewareOpen && paletteOpen) {
            paletteReturnFocus = $refs.middlewareTrigger;
            middlewareOpen = false;
        } else if (selected !== 'request' || ! inspectorOpen || ! barVisible) {
            middlewareOpen = false;
        }
    "
    @keydown.escape="
        if (middlewareOpen) {
            $event.preventDefault();
            $event.stopPropagation();
            middlewareOpen = false;
            $refs.middlewareTrigger.focus();
        }
    "
>
    <button
        type="button"
        data-ndb-request-middleware-trigger
        x-ref="middlewareTrigger"
        :id="$id('newdebugbar-request-middleware-trigger')"
        :aria-controls="$id('newdebugbar-request-middleware-popover')"
        :aria-expanded="middlewareOpen"
        @click.stop="middlewareOpen = ! middlewareOpen"
        class="ndb:flex ndb:w-fit ndb:items-center ndb:gap-2 ndb:rounded-sm ndb:text-left ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-4 ndb:focus-visible:outline-indigo-500"
    >
        <span><?php echo e(count($middleware)); ?> middleware</span>
        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down',':class' => 'middlewareOpen ? \'ndb:rotate-180\' : \'\'','class' => 'ndb:size-3.5 ndb:text-zinc-400 ndb:transition']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down',':class' => 'middlewareOpen ? \'ndb:rotate-180\' : \'\'','class' => 'ndb:size-3.5 ndb:text-zinc-400 ndb:transition']); ?>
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

    <template x-if="middlewareOpen">
        <template x-teleport="#newdebugbar">
            <?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['anchored' => true,'xAnchor.bottomStart.offset.12.fixed' => '
                    document.getElementById($id(\'newdebugbar-request-middleware-trigger\'))
                ','xInit' => '$nextTick(() => $el.querySelector(\'ol\').focus({ preventScroll: true }))','@click.outside' => 'middlewareOpen = false','@keydown.escape.stop.prevent' => '
                    middlewareOpen = false;
                    $refs.middlewareTrigger.focus();
                ','@keydown.tab.stop.prevent' => '
                    middlewareOpen = false;
                    $refs.middlewareTrigger.focus();
                ','dataNdbRequestMiddlewarePopover' => true,':id' => '$id(\'newdebugbar-request-middleware-popover\')',':style' => '{ visibility: $anchor.x !== 0 || $anchor.y !== 0 ? \'visible\' : \'hidden\' }','role' => 'region','ariaLabel' => 'Middleware','tabindex' => '-1','widthClass' => 'ndb:w-[min(32rem,calc(100vw-2rem))]','surfaceClass' => 'ndb:p-0','arrowClass' => 'ndb:hidden','class' => 'ndb:pointer-events-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['anchored' => true,'x-anchor.bottom-start.offset.12.fixed' => '
                    document.getElementById($id(\'newdebugbar-request-middleware-trigger\'))
                ','x-init' => '$nextTick(() => $el.querySelector(\'ol\').focus({ preventScroll: true }))','@click.outside' => 'middlewareOpen = false','@keydown.escape.stop.prevent' => '
                    middlewareOpen = false;
                    $refs.middlewareTrigger.focus();
                ','@keydown.tab.stop.prevent' => '
                    middlewareOpen = false;
                    $refs.middlewareTrigger.focus();
                ','data-ndb-request-middleware-popover' => true,':id' => '$id(\'newdebugbar-request-middleware-popover\')',':style' => '{ visibility: $anchor.x !== 0 || $anchor.y !== 0 ? \'visible\' : \'hidden\' }','role' => 'region','aria-label' => 'Middleware','tabindex' => '-1','width-class' => 'ndb:w-[min(32rem,calc(100vw-2rem))]','surface-class' => 'ndb:p-0','arrow-class' => 'ndb:hidden','class' => 'ndb:pointer-events-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <ol
                    tabindex="0"
                    aria-label="Middleware list"
                    class="ndb:max-h-[min(24rem,60dvh)] ndb:space-y-3 ndb:overflow-y-auto ndb:overscroll-contain ndb:p-4 ndb:text-xs ndb:leading-5 ndb:focus-visible:outline-2 ndb:focus-visible:-outline-offset-2 ndb:focus-visible:outline-indigo-500"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $middleware; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <code data-ndb-language="php" class="ndb:[overflow-wrap:anywhere]"><?php echo e($name); ?></code>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ol>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\request-middleware.blade.php ENDPATH**/ ?>