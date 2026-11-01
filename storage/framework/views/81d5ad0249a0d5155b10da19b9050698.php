
<div x-cloak x-show.important="toolbarIsCorner" data-ndb-corner-toolbar class="ndb:flex ndb:h-full ndb:w-full">
    <?php if (isset($component)) { $__componentOriginal61ddddfc9eeab4019867c203a23fc348 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal61ddddfc9eeab4019867c203a23fc348 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-switcher','data' => ['scope' => 'corner','class' => 'ndb:w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['scope' => 'corner','class' => 'ndb:w-full']); ?>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/corner-toolbar.blade.php ENDPATH**/ ?>