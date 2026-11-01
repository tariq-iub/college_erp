<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id',
    'menu',
    'label',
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
    'id',
    'menu',
    'label',
    'direction' => 'dynamic',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $expanded = $menu === 'header-actions';
    $actionAttribute = $expanded ? 'data-ndb-header-mobile-action' : 'data-ndb-mobile-toolbar-action';
    $actions = [
        ['key' => 'palette', 'label' => 'Command palette', 'icon' => 'search', 'click' => 'openPalette()'],
        $expanded
            ? ['key' => 'shrink', 'label' => 'Shrink inspector', 'icon' => 'shrink', 'click' => 'closeInspector()']
            : ['key' => 'inspector', 'label' => 'Open', 'icon' => 'expand', 'click' => "openInspector('request')"],
        ['key' => 'dismiss', 'label' => 'Hide until reload', 'icon' => 'close', 'click' => 'dismissBar()'],
    ];
?>

<?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['id' => ''.e($id).'','xCloak' => true,'xShow.important' => 'mobileToolbarMenu === \''.e($menu).'\'','xTransition:enter' => 'ndb:transition ndb:duration-150 ndb:ease-out','xTransition:enterStart' => 'ndb:scale-95 ndb:opacity-0','xTransition:enterEnd' => 'ndb:scale-100 ndb:opacity-100','xTransition:leave' => 'ndb:transition ndb:duration-100 ndb:ease-in','xTransition:leaveStart' => 'ndb:scale-100 ndb:opacity-100','xTransition:leaveEnd' => 'ndb:scale-95 ndb:opacity-0','role' => 'menu','ariaLabel' => ''.e($label).'','@dragstart.stop' => '','@keydown.tab.stop' => 'keepFocusWithin($event, $el)','@keydown.arrowUp.prevent' => 'moveMobileToolbarMenu(-1, $el)','@keydown.arrowDown.prevent' => 'moveMobileToolbarMenu(1, $el)','@resize.window' => 'closeMobileToolbarMenu(false)','dataNdbMobileToolbarMenu' => ''.e($menu).'','direction' => $direction,'mobileMenu' => $menu,'widthClass' => 'ndb:w-80 ndb:max-w-[calc(100vw-2.5rem)]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => ''.e($id).'','x-cloak' => true,'x-show.important' => 'mobileToolbarMenu === \''.e($menu).'\'','x-transition:enter' => 'ndb:transition ndb:duration-150 ndb:ease-out','x-transition:enter-start' => 'ndb:scale-95 ndb:opacity-0','x-transition:enter-end' => 'ndb:scale-100 ndb:opacity-100','x-transition:leave' => 'ndb:transition ndb:duration-100 ndb:ease-in','x-transition:leave-start' => 'ndb:scale-100 ndb:opacity-100','x-transition:leave-end' => 'ndb:scale-95 ndb:opacity-0','role' => 'menu','aria-label' => ''.e($label).'','@dragstart.stop' => '','@keydown.tab.stop' => 'keepFocusWithin($event, $el)','@keydown.arrow-up.prevent' => 'moveMobileToolbarMenu(-1, $el)','@keydown.arrow-down.prevent' => 'moveMobileToolbarMenu(1, $el)','@resize.window' => 'closeMobileToolbarMenu(false)','data-ndb-mobile-toolbar-menu' => ''.e($menu).'','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'mobile-menu' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menu),'width-class' => 'ndb:w-80 ndb:max-w-[calc(100vw-2.5rem)]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div
        data-ndb-mobile-toolbar-popover-items
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb-scrollbar ndb:flex ndb:flex-col ndb:gap-0.5 ndb:overflow-y-auto ndb:overscroll-contain',
            'ndb:max-h-[calc(min(82dvh,780px)-6rem)]' => $expanded,
            'ndb:max-h-[calc(100dvh-6.5rem)]' => ! $expanded,
        ]); ?>"
    >
        <div role="group" aria-label="Controls" class="ndb:flex ndb:shrink-0 ndb:flex-col ndb:gap-0.5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    type="button"
                    role="menuitem"
                    <?php echo e($actionAttribute); ?>="<?php echo e($action['key']); ?>"
                    @click="<?php echo e($action['click']); ?>"
                    class="ndb:flex ndb:min-h-11 ndb:w-full ndb:items-center ndb:gap-3 ndb:rounded-lg ndb:px-3 ndb:py-2 ndb:text-left ndb:transition-colors ndb:hover:bg-zinc-100 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:hover:bg-white/10"
                >
                    <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => $action['icon'],'class' => 'ndb:size-4 ndb:text-zinc-500 ndb:dark:text-zinc-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($action['icon']),'class' => 'ndb:size-4 ndb:text-zinc-500 ndb:dark:text-zinc-400']); ?>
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
                    <span class="ndb:text-sm ndb:font-medium"><?php echo e($action['label']); ?></span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php if (isset($component)) { $__componentOriginal8c29a4183638e864b026a0775ee3721d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c29a4183638e864b026a0775ee3721d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.theme-menu-item','data' => ['attributes' => new \Illuminate\View\ComponentAttributeBag([$actionAttribute => 'theme'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::theme-menu-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(new \Illuminate\View\ComponentAttributeBag([$actionAttribute => 'theme']))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c29a4183638e864b026a0775ee3721d)): ?>
<?php $attributes = $__attributesOriginal8c29a4183638e864b026a0775ee3721d; ?>
<?php unset($__attributesOriginal8c29a4183638e864b026a0775ee3721d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c29a4183638e864b026a0775ee3721d)): ?>
<?php $component = $__componentOriginal8c29a4183638e864b026a0775ee3721d; ?>
<?php unset($__componentOriginal8c29a4183638e864b026a0775ee3721d); ?>
<?php endif; ?>
        <div
            role="separator"
            class="ndb:mx-2 ndb:my-2 ndb:h-px ndb:shrink-0 ndb:bg-zinc-200 ndb:dark:bg-zinc-800"
        ></div>
        <template x-if="mobileToolbarMenu === '<?php echo e($menu); ?>'">
            <?php if (isset($component)) { $__componentOriginale08547ddcf9a870af8f4c7ff901b6d11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale08547ddcf9a870af8f4c7ff901b6d11 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-navigation','data' => ['mobile' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-navigation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['mobile' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale08547ddcf9a870af8f4c7ff901b6d11)): ?>
<?php $attributes = $__attributesOriginale08547ddcf9a870af8f4c7ff901b6d11; ?>
<?php unset($__attributesOriginale08547ddcf9a870af8f4c7ff901b6d11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale08547ddcf9a870af8f4c7ff901b6d11)): ?>
<?php $component = $__componentOriginale08547ddcf9a870af8f4c7ff901b6d11; ?>
<?php unset($__componentOriginale08547ddcf9a870af8f4c7ff901b6d11); ?>
<?php endif; ?>
        </template>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/mobile-toolbar-popover.blade.php ENDPATH**/ ?>