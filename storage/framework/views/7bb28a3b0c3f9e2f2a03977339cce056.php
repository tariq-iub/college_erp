
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile !== [] && is_array($inspector)): ?>
    <div
        data-ndb-loaded-inspector="<?php echo e($inspectorKey); ?>"
        x-data="createInspector(<?php echo \Illuminate\Support\Js::from($inspectorKey)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($profileId)->toHtml() ?>)"
        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'profile-inspector-'.e($profileId).'-'.e($inspectorKey).''; ?>wire:key="profile-inspector-<?php echo e($profileId); ?>-<?php echo e($inspectorKey); ?>"
        x-cloak
        x-show.important="loadedInspector === <?php echo \Illuminate\Support\Js::from($inspectorKey)->toHtml() ?> || requestedInspector === <?php echo \Illuminate\Support\Js::from($inspectorKey)->toHtml() ?>"
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:px-3 ndb:py-3 ndb:sm:px-0 ndb:sm:py-6 ndb:lg:min-h-0',
            'ndb:lg:shrink-0' => $inspectorKey === 'request',
            'ndb:lg:flex-1' => $inspectorKey !== 'request',
        ]); ?>"
    >
        <section
            data-ndb-inspector-panel="<?php echo e($inspectorKey); ?>"
            class="ndb:space-y-3 ndb:sm:space-y-4 ndb:lg:flex ndb:lg:h-full ndb:lg:min-h-0 ndb:lg:flex-col ndb:lg:gap-4 ndb:lg:space-y-0"
        >
            <?php ($collectionDropped = (int) ($inspector['summary']['dropped_count'] ?? 0)); ?>
            <?php ($collectionRetained = (int) ($inspector['summary']['retained_count'] ?? count($inspector['payload']['items'] ?? []))); ?>
            <?php ($collectionTotal = (int) ($inspector['summary']['count'] ?? ($collectionRetained + $collectionDropped))); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inspectorKey !== 'notifications' && $collectionDropped > 0): ?>
                <div
                    data-ndb-collection-status="<?php echo e($inspectorKey); ?>"
                    role="status"
                    class="ndb:rounded-lg ndb:border ndb:border-amber-200 ndb:bg-amber-50/60 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-amber-800 ndb:dark:border-amber-950 ndb:dark:bg-amber-950/25 ndb:dark:text-amber-300"
                >
                    Showing <?php echo e(number_format($collectionRetained)); ?> of <?php echo e(number_format($collectionTotal)); ?> <?php echo e(strtolower($inspector['label'])); ?>.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inspectorKey === 'notifications' && $collectionDropped > 0): ?>
                <div
                    data-ndb-collection-status="notifications"
                    role="status"
                    class="ndb:rounded-lg ndb:border ndb:border-amber-200 ndb:bg-amber-50/60 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-amber-800 ndb:dark:border-amber-950 ndb:dark:bg-amber-950/25 ndb:dark:text-amber-300"
                >
                    Showing <?php echo e(number_format($collectionRetained)); ?> of <?php echo e(number_format((int) ($inspector['summary']['delivery_count'] ?? $collectionTotal))); ?> channel
                    attempts.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inspectorKey === 'queries' && (int) ($inspector['summary']['transaction_dropped_count'] ?? 0) > 0): ?>
                <div
                    data-ndb-collection-status="query-transactions"
                    role="status"
                    class="ndb:rounded-lg ndb:border ndb:border-amber-200 ndb:bg-amber-50/60 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-amber-800 ndb:dark:border-amber-950 ndb:dark:bg-amber-950/25 ndb:dark:text-amber-300"
                >
                    Showing <?php echo e(number_format((int) ($inspector['summary']['transaction_retained_count'] ?? count($inspector['payload']['transactions'] ?? [])))); ?> of <?php echo e(number_format((int) ($inspector['summary']['transaction_count'] ?? 0))); ?> query
                    transaction events.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inspectorKey === 'timeline' && ($inspector['payload']['incomplete'] ?? false)): ?>
                <div
                    data-ndb-timeline-incomplete
                    role="status"
                    class="ndb:rounded-lg ndb:border ndb:border-amber-200 ndb:bg-amber-50/60 ndb:px-3 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-amber-800 ndb:dark:border-amber-950 ndb:dark:bg-amber-950/25 ndb:dark:text-amber-300"
                >
                    Timeline incomplete: <?php echo e(number_format((int) ($inspector['payload']['omitted_count'] ?? 0))); ?> source
                    events were omitted.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php echo $__env->first(['newdebugbar::livewire.inspectors.'.$inspectorKey, 'newdebugbar::livewire.inspectors.default'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    </div>
<?php else: ?>
    <div data-ndb-inspector-expired class="ndb:p-8 ndb:text-center">
        <p class="ndb:text-sm ndb:font-semibold">This request is no longer available.</p>
        <p class="ndb:mt-1 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
            It may have expired or been cleared.
        </p>
        <p class="ndb:mt-3 ndb:text-xs ndb:font-semibold">Reload the page to capture a new request.</p>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspector-panel.blade.php ENDPATH**/ ?>