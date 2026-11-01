<template x-if="selectedQueueActivity.attempts.length > 0">
    <section
        data-ndb-queue-attempts
        aria-labelledby="newdebugbar-queue-attempts-heading"
        class="ndb:border-t ndb:border-zinc-200/90 ndb:p-3 ndb:sm:p-4 ndb:dark:border-zinc-800"
    >
        <h4 id="newdebugbar-queue-attempts-heading" class="ndb:mb-3 ndb:text-xs ndb:font-bold">Attempts</h4>
        <div class="ndb:divide-y ndb:divide-zinc-200/90 ndb:border-y ndb:border-zinc-200/90 ndb:dark:divide-zinc-800 ndb:dark:border-zinc-800">
            <template x-for="attempt in selectedQueueActivity.attempts" :key="attempt.sequence">
                <article
                    data-ndb-queue-attempt
                    class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:py-2.5 ndb:sm:grid-cols-[5rem_6rem_minmax(0,1fr)_auto] ndb:sm:items-center ndb:sm:py-3"
                >
                    <span
                        class="ndb:text-xs ndb:font-bold ndb:tabular-nums"
                        x-text="attempt.attempt === null ? `Attempt ${attempt.sequence}` : `Attempt ${attempt.attempt}`"
                    ></span>
                    <span class="ndb:text-xs ndb:font-semibold" x-text="attempt.status_label"></span>
                    <span
                        class="ndb:min-w-0 ndb:break-all ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                        x-text="attempt.exception_class ?? attempt.recorded_at ?? 'No exception recorded'"
                    ></span>
                    <?php if (isset($component)) { $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-action','data' => ['icon' => 'external-link','xShow.important' => 'attempt.profile_id','@click' => 'inspector.openRelatedProfile(attempt.profile_id, \'queue\')','class' => 'ndb:h-9 ndb:min-h-0 ndb:bg-transparent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'external-link','x-show.important' => 'attempt.profile_id','@click' => 'inspector.openRelatedProfile(attempt.profile_id, \'queue\')','class' => 'ndb:h-9 ndb:min-h-0 ndb:bg-transparent']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Open worker <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $attributes = $__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__attributesOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722)): ?>
<?php $component = $__componentOriginal0665db0a2f53c88ae37fb34dfb73c722; ?>
<?php unset($__componentOriginal0665db0a2f53c88ae37fb34dfb73c722); ?>
<?php endif; ?>
                </article>
            </template>
        </div>
    </section>
</template>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\queue\attempts.blade.php ENDPATH**/ ?>