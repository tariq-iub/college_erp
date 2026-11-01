
<?php
    $cacheItems = array_values($inspector['payload']['items'] ?? []);
    $cacheSummary = $inspector['summary'] ?? [];
?>

<div data-ndb-cache x-init="refresh()" class="ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col">
    <script type="application/json" data-ndb-cache-payload>
        <?php echo e(base64_encode(json_encode($cacheItems, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cacheItems !== []): ?>
        <?php if (isset($component)) { $__componentOriginal169ded3e143429b80f10fb2f10bb7b0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal169ded3e143429b80f10fb2f10bb7b0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.cache-workspace','data' => ['items' => $cacheItems,'summary' => $cacheSummary]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::cache-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cacheItems),'summary' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cacheSummary)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal169ded3e143429b80f10fb2f10bb7b0f)): ?>
<?php $attributes = $__attributesOriginal169ded3e143429b80f10fb2f10bb7b0f; ?>
<?php unset($__attributesOriginal169ded3e143429b80f10fb2f10bb7b0f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal169ded3e143429b80f10fb2f10bb7b0f)): ?>
<?php $component = $__componentOriginal169ded3e143429b80f10fb2f10bb7b0f; ?>
<?php unset($__componentOriginal169ded3e143429b80f10fb2f10bb7b0f); ?>
<?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['centered' => true,'dataNdbCacheEmpty' => true,'label' => 'No cache operations were captured for this request.','description' => 'Reads, writes, deletes, and store flushes will appear here when Laravel emits them.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['centered' => true,'data-ndb-cache-empty' => true,'label' => 'No cache operations were captured for this request.','description' => 'Reads, writes, deletes, and store flushes will appear here when Laravel emits them.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $attributes = $__attributesOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__attributesOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $component = $__componentOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__componentOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\cache.blade.php ENDPATH**/ ?>