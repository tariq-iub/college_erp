<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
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
    'darkSurface' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div role="group" aria-label="Window controls" <?php echo e($attributes->class('ndb:flex ndb:items-center')); ?>>
    <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['name' => 'expand','iconClass' => 'ndb:size-4 ndb:translate-x-2','darkSurface' => $darkSurface,'colorOnly' => true,'dataNdbWindowAction' => 'expand','@click' => 'openInspector()','xBind:disabled' => 'inspectorOpen',':ariaLabel' => 'inspectorOpen ? \'Expand debug bar (already expanded)\' : \'Expand debug bar\'',':title' => 'inspectorOpen ? \'Already expanded\' : \'Expand debug bar\'','class' => 'ndb:size-8 ndb:rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'expand','icon-class' => 'ndb:size-4 ndb:translate-x-2','dark-surface' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($darkSurface),'color-only' => true,'data-ndb-window-action' => 'expand','@click' => 'openInspector()','x-bind:disabled' => 'inspectorOpen',':aria-label' => 'inspectorOpen ? \'Expand debug bar (already expanded)\' : \'Expand debug bar\'',':title' => 'inspectorOpen ? \'Already expanded\' : \'Expand debug bar\'','class' => 'ndb:size-8 ndb:rounded-lg']); ?>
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
    <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['name' => 'shrink','darkSurface' => $darkSurface,'colorOnly' => true,'dataNdbWindowAction' => 'shrink','@click' => 'closeInspector()','xBind:disabled' => '! inspectorOpen',':ariaLabel' => 'inspectorOpen ? \'Shrink debug bar\' : \'Shrink debug bar (already compact)\'',':title' => 'inspectorOpen ? \'Shrink debug bar\' : \'Already compact\'','class' => 'ndb:size-8 ndb:rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shrink','dark-surface' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($darkSurface),'color-only' => true,'data-ndb-window-action' => 'shrink','@click' => 'closeInspector()','x-bind:disabled' => '! inspectorOpen',':aria-label' => 'inspectorOpen ? \'Shrink debug bar\' : \'Shrink debug bar (already compact)\'',':title' => 'inspectorOpen ? \'Shrink debug bar\' : \'Already compact\'','class' => 'ndb:size-8 ndb:rounded-lg']); ?>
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
    <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['name' => 'close','iconClass' => 'ndb:size-4 ndb:-translate-x-2','darkSurface' => $darkSurface,'colorOnly' => true,'dataNdbWindowAction' => 'close','@click' => 'dismissBar()','class' => 'ndb:size-8 ndb:rounded-lg','ariaLabel' => 'Close debug bar until reload','title' => 'Close debug bar until reload']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'close','icon-class' => 'ndb:size-4 ndb:-translate-x-2','dark-surface' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($darkSurface),'color-only' => true,'data-ndb-window-action' => 'close','@click' => 'dismissBar()','class' => 'ndb:size-8 ndb:rounded-lg','aria-label' => 'Close debug bar until reload','title' => 'Close debug bar until reload']); ?>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/window-controls.blade.php ENDPATH**/ ?>