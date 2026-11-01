<div
    data-ndb-http-client-list-heading
    class="ndb:sticky ndb:top-0 ndb:z-10 ndb:grid ndb:h-auto ndb:grid-cols-[3rem_minmax(0,1fr)_3.5rem_4.75rem] ndb:items-center ndb:gap-x-2 ndb:border-b ndb:border-zinc-200/90 ndb:bg-white/95 ndb:px-3 ndb:py-2 ndb:text-[11px] ndb:font-semibold ndb:text-zinc-400 ndb:backdrop-blur-sm ndb:dark:border-zinc-800 ndb:dark:bg-zinc-950/95"
>
    <span>Method</span>
    <span>Request</span>
    <span class="ndb:text-right">Status</span>
    <span class="ndb:flex ndb:justify-end">
        <?php if (isset($component)) { $__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-sort-heading','data' => ['label' => 'Time','align' => 'right','active' => 'httpClientSort === \'duration\'','direction' => 'httpClientSortDirection','dataNdbHttpClientSortHeading' => 'duration','@click' => 'toggleHttpClientSort(\'duration\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-sort-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Time','align' => 'right','active' => 'httpClientSort === \'duration\'','direction' => 'httpClientSortDirection','data-ndb-http-client-sort-heading' => 'duration','@click' => 'toggleHttpClientSort(\'duration\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2)): ?>
<?php $attributes = $__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2; ?>
<?php unset($__attributesOriginal04acd87c6a0613f70e19f4ae77d80ac2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2)): ?>
<?php $component = $__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2; ?>
<?php unset($__componentOriginal04acd87c6a0613f70e19f4ae77d80ac2); ?>
<?php endif; ?>
    </span>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\http-client-list-heading.blade.php ENDPATH**/ ?>