<ol data-ndb-livewire-activity-list aria-label="Livewire activity timeline" class="ndb:m-0 ndb:list-none ndb:p-3">
    <template x-for="(item, index) in filteredLivewireActivity" :key="item.id">
        <li data-ndb-livewire-activity-timeline-item class="ndb:flex ndb:min-w-0 ndb:gap-3">
            <span aria-hidden="true" class="ndb:relative ndb:w-4 ndb:shrink-0">
                <span
                    data-ndb-livewire-activity-connector
                    x-show.important="index < filteredLivewireActivity.length - 1"
                    class="ndb:absolute ndb:top-5 ndb:-bottom-5 ndb:left-1/2 ndb:w-px ndb:-translate-x-1/2 ndb:bg-zinc-200 ndb:dark:bg-zinc-800"
                ></span>
                <span
                    data-ndb-livewire-activity-dot
                    class="ndb:absolute ndb:top-5 ndb:left-1/2 ndb:z-10 ndb:size-2.5 ndb:-translate-x-1/2 ndb:-translate-y-1/2 ndb:rounded-full ndb:ring-4 ndb:ring-white ndb:dark:ring-zinc-950"
                    :class="item.status === 'failed' || item.status === 'failed_validation'
                        ? 'ndb:bg-red-500'
                        : item.status === 'updating' || livewireSelectedActivityId === item.id
                          ? 'ndb:bg-indigo-500'
                          : 'ndb:bg-zinc-300 ndb:dark:bg-zinc-700'"
                ></span>
            </span>

            <div class="ndb:min-w-0 ndb:flex-1 ndb:pb-2">
                <?php echo $__env->make('newdebugbar::livewire.livewire.activity-item', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </li>
    </template>
</ol>

<div x-show.important="filteredLivewireActivity.length === 0" class="ndb:p-3">
    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No Livewire activity matches this view.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No Livewire activity matches this view.']); ?>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\livewire\activity.blade.php ENDPATH**/ ?>