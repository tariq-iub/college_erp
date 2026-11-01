<?php if (isset($component)) { $__componentOriginalce38ee26364955d649d93f8597850ab2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce38ee26364955d649d93f8597850ab2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-header','data' => ['layout' => 'wrap','dataNdbHttpClientHeader' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['layout' => 'wrap','data-ndb-http-client-header' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('title', null, []); ?> 
        <div class="ndb:grid ndb:min-w-0 ndb:flex-1 ndb:grid-cols-[3rem_minmax(0,1fr)] ndb:items-center ndb:gap-x-2 ndb:gap-y-1">
            <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['outlined' => true,'dataNdbHttpClientDetailMethod' => true,'xText' => 'selectedHttpClientRequest.method']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['outlined' => true,'data-ndb-http-client-detail-method' => true,'x-text' => 'selectedHttpClientRequest.method']); ?>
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
            <h3
                data-ndb-http-client-detail-host
                :title="selectedHttpClientRequest.host"
                class="ndb:min-w-0 ndb:break-all ndb:text-sm ndb:font-bold ndb:leading-5"
                x-text="selectedHttpClientRequest.host"
            ></h3>
            <p
                data-ndb-http-client-detail-path
                :title="selectedHttpClientRequest.url"
                class="ndb:col-span-2 ndb:min-w-0 ndb:break-all ndb:text-xs ndb:leading-5"
                x-text="
                    selectedHttpClientRequest.path +
                    (selectedHttpClientRequest.query ? '?' + selectedHttpClientRequest.query : '')
                "
            ></p>
        </div>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('aside', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'link','dataNdbHttpClientCopyUrl' => true,'copyExpression' => 'selectedHttpClientRequest.url','class' => 'ndb:shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'link','data-ndb-http-client-copy-url' => true,'copy-expression' => 'selectedHttpClientRequest.url','class' => 'ndb:shrink-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            Copy URL
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $attributes = $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $component = $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
     <?php $__env->endSlot(); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-header.blade.php ENDPATH**/ ?>