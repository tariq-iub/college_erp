<?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['dataNdbCacheHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-cache-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('title', null, []); ?> 
        <h3 class="ndb:flex ndb:min-w-0 ndb:flex-nowrap ndb:items-center ndb:gap-2 ndb:overflow-hidden">
            <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['outlined' => true,'wide' => true,'dataNdbCacheDetailOperation' => true,'xText' => 'selectedCacheOperation.operation_label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['outlined' => true,'wide' => true,'data-ndb-cache-detail-operation' => true,'x-text' => 'selectedCacheOperation.operation_label']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $attributes = $__attributesOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__attributesOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $component = $__componentOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__componentOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
            <span
                data-ndb-cache-detail-key
                :title="selectedCacheOperation.key_label"
                class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-bold ndb:leading-5 ndb:text-zinc-700 ndb:dark:text-zinc-200"
                x-text="selectedCacheOperation.key_label"
            ></span>
        </h3>
     <?php $__env->endSlot(); ?>
     <?php $__env->slot('aside', null, []); ?>  <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $attributes = $__attributesOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__attributesOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce38ee26364955d649d93f8597850ab2)): ?>
<?php $component = $__componentOriginalce38ee26364955d649d93f8597850ab2; ?>
<?php unset($__componentOriginalce38ee26364955d649d93f8597850ab2); ?>
<?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\cache-header.blade.php ENDPATH**/ ?>