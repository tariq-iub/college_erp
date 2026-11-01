<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'scope',
    'direction' => 'dynamic',
    'darkSurface' => false,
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
    'darkSurface' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $themes = [
        'system' => ['System', 'monitor'],
        'light' => ['Light', 'sun'],
        'dark' => ['Dark', 'moon'],
    ];
?>

<div
    data-ndb-theme-control="<?php echo e($scope); ?>"
    @click.outside="if (themeMenuScope === <?php echo \Illuminate\Support\Js::from($scope)->toHtml() ?>) closeThemeMenu(false)"
    class="ndb:relative ndb:flex ndb:shrink-0"
>
    <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['darkSurface' => $darkSurface,'dataNdbThemeTrigger' => ''.e($scope).'','@click' => 'toggleThemeMenu(\''.e($scope).'\', $el)',':ariaExpanded' => 'themeMenuScope === \''.e($scope).'\'',':ariaLabel' => '`Color theme: ${theme === \'system\' ? \'System\' : theme === \'light\' ? \'Light\' : \'Dark\'}`',':title' => '`Color theme: ${theme === \'system\' ? \'System\' : theme === \'light\' ? \'Light\' : \'Dark\'}`','ariaHaspopup' => 'menu','ariaControls' => 'newdebugbar-theme-menu-'.e($scope).'','attributes' => $attributes->class('ndb:size-9 ndb:rounded-xl')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dark-surface' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($darkSurface),'data-ndb-theme-trigger' => ''.e($scope).'','@click' => 'toggleThemeMenu(\''.e($scope).'\', $el)',':aria-expanded' => 'themeMenuScope === \''.e($scope).'\'',':aria-label' => '`Color theme: ${theme === \'system\' ? \'System\' : theme === \'light\' ? \'Light\' : \'Dark\'}`',':title' => '`Color theme: ${theme === \'system\' ? \'System\' : theme === \'light\' ? \'Light\' : \'Dark\'}`','aria-haspopup' => 'menu','aria-controls' => 'newdebugbar-theme-menu-'.e($scope).'','attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($attributes->class('ndb:size-9 ndb:rounded-xl'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <span
                x-cloak
                x-show.important="theme === <?php echo \Illuminate\Support\Js::from($theme)->toHtml() ?>"
                class="ndb:flex ndb:items-center ndb:justify-center ndb:leading-none"
            >
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => $icon,'class' => 'ndb:size-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'class' => 'ndb:size-4']); ?>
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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

    <?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['direction' => $direction,'align' => 'right','widthClass' => 'ndb:w-44','surfaceClass' => 'ndb:p-1.5','xCloak' => true,'xShow.important' => 'themeMenuScope === \''.e($scope).'\'','xTransition:enter' => 'ndb:transition ndb:duration-100 ndb:ease-out','xTransition:enterStart' => 'ndb:translate-y-1 ndb:scale-95 ndb:opacity-0','xTransition:enterEnd' => 'ndb:translate-y-0 ndb:scale-100 ndb:opacity-100','xTransition:leave' => 'ndb:transition ndb:duration-75 ndb:ease-in','xTransition:leaveStart' => 'ndb:translate-y-0 ndb:scale-100 ndb:opacity-100','xTransition:leaveEnd' => 'ndb:translate-y-1 ndb:scale-95 ndb:opacity-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'align' => 'right','width-class' => 'ndb:w-44','surface-class' => 'ndb:p-1.5','x-cloak' => true,'x-show.important' => 'themeMenuScope === \''.e($scope).'\'','x-transition:enter' => 'ndb:transition ndb:duration-100 ndb:ease-out','x-transition:enter-start' => 'ndb:translate-y-1 ndb:scale-95 ndb:opacity-0','x-transition:enter-end' => 'ndb:translate-y-0 ndb:scale-100 ndb:opacity-100','x-transition:leave' => 'ndb:transition ndb:duration-75 ndb:ease-in','x-transition:leave-start' => 'ndb:translate-y-0 ndb:scale-100 ndb:opacity-100','x-transition:leave-end' => 'ndb:translate-y-1 ndb:scale-95 ndb:opacity-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div
            id="newdebugbar-theme-menu-<?php echo e($scope); ?>"
            data-ndb-theme-menu="<?php echo e($scope); ?>"
            role="menu"
            aria-label="Color theme"
            @keydown.down.prevent="moveThemeMenu(1, $el)"
            @keydown.up.prevent="moveThemeMenu(-1, $el)"
            @keydown.home.prevent="$el.querySelector('[data-ndb-theme-option]')?.focus()"
            @keydown.end.prevent="$el.querySelector('[data-ndb-theme-option]:last-child')?.focus()"
        >
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    type="button"
                    role="menuitemradio"
                    data-ndb-theme-option="<?php echo e($theme); ?>"
                    @click="setTheme(<?php echo \Illuminate\Support\Js::from($theme)->toHtml() ?>); closeThemeMenu()"
                    :aria-checked="theme === <?php echo \Illuminate\Support\Js::from($theme)->toHtml() ?>"
                    :class="theme === <?php echo \Illuminate\Support\Js::from($theme)->toHtml() ?> ? 'ndb:bg-indigo-50 ndb:text-indigo-700 ndb:dark:bg-indigo-950/70 ndb:dark:text-indigo-300' : 'ndb:text-zinc-700 ndb:hover:bg-zinc-100 ndb:dark:text-zinc-200 ndb:dark:hover:bg-white/10'"
                    class="ndb:flex ndb:min-h-10 ndb:w-full ndb:items-center ndb:gap-3 ndb:rounded-lg ndb:px-3 ndb:py-2 ndb:text-left ndb:transition-colors ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500"
                >
                    <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => $icon,'class' => 'ndb:size-4 ndb:shrink-0 ndb:text-zinc-500 ndb:dark:text-zinc-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'class' => 'ndb:size-4 ndb:shrink-0 ndb:text-zinc-500 ndb:dark:text-zinc-400']); ?>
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
                    <span class="ndb:min-w-0 ndb:flex-1 ndb:text-sm ndb:font-medium"><?php echo e($label); ?></span>
                    <span
                        x-cloak
                        x-show.important="theme === <?php echo \Illuminate\Support\Js::from($theme)->toHtml() ?>"
                        class="ndb:flex ndb:size-4 ndb:shrink-0 ndb:items-center ndb:justify-center"
                    >
                        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'check','class' => 'ndb:size-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'ndb:size-4']); ?>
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
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/theme-toggle.blade.php ENDPATH**/ ?>