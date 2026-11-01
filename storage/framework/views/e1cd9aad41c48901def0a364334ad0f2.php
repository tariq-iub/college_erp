<?php if (isset($component)) { $__componentOriginal40182f38a76530fb5c4f622ced947a81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal40182f38a76530fb5c4f622ced947a81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tabs','data' => ['label' => 'Livewire view','variant' => 'segmented','class' => 'ndb:w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Livewire view','variant' => 'segmented','class' => 'ndb:w-full']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbLivewireTab' => 'activity','@click' => 'setLivewireTab(\'activity\')',':ariaPressed' => 'livewireTab === \'activity\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-livewire-tab' => 'activity','@click' => 'setLivewireTab(\'activity\')',':aria-pressed' => 'livewireTab === \'activity\'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <span>Activity</span>
        <span class="ndb:text-xs ndb:font-bold ndb:tabular-nums ndb:opacity-65" x-text="livewireActivity.length"></span>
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
    <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbLivewireTab' => 'components','@click' => 'setLivewireTab(\'components\')',':ariaPressed' => 'livewireTab === \'components\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-livewire-tab' => 'components','@click' => 'setLivewireTab(\'components\')',':aria-pressed' => 'livewireTab === \'components\'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <span>Components</span>
        <span
            class="ndb:text-xs ndb:font-bold ndb:tabular-nums ndb:opacity-65"
            x-text="livewireComponents.length"
        ></span>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $attributes = $__attributesOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__attributesOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $component = $__componentOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__componentOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\livewire\view-tabs.blade.php ENDPATH**/ ?>