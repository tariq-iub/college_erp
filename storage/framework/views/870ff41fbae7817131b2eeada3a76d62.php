<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['mobile' => false]));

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

foreach (array_filter((['mobile' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    data-ndb-inspector-list
    <?php echo e($attributes->class(['ndb:flex ndb:min-h-0 ndb:flex-col ndb:gap-3', 'ndb:flex-1' => ! $mobile, 'ndb:shrink-0' => $mobile])); ?>

>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['favorites' => true, 'inspectors' => false]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $favorite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div
            role="group"
            aria-label="<?php echo e($favorite ? 'Favorites' : 'Inspectors'); ?>"
            x-show.important="navigationInspectors(<?php echo \Illuminate\Support\Js::from($favorite)->toHtml() ?>).length > 0"
        >
            <p
                data-ndb-<?php echo e($group); ?>-heading
                <?php if(! $mobile): ?> x-show.important="favorites.length > 0" <?php endif; ?>
                class="ndb:px-2.5 ndb:pb-1.5 ndb:pt-1 ndb:text-xs ndb:font-bold ndb:uppercase ndb:tracking-[0.14em] ndb:text-zinc-400"
            >
                <?php echo e($favorite ? 'Favorites' : 'Inspectors'); ?>

            </p>
            <div
                x-sort="sortInspector($item, $position)"
                x-sort:config="inspectorSortConfig"
                data-ndb-sort-group="<?php echo e($group); ?>"
                class="ndb:flex ndb:flex-col ndb:gap-0.5"
            >
                <template x-for="inspectorLink in navigationInspectors(<?php echo \Illuminate\Support\Js::from($favorite)->toHtml() ?>)" :key="inspectorLink.key">
                    <div
                        x-sort:item="inspectorLink.key"
                        :data-ndb-inspector="inspectorLink.key"
                        data-ndb-inspector-visible="true"
                        :data-ndb-favorite="isFavorite(inspectorLink.key) ? 'true' : 'false'"
                        class="ndb:group ndb:relative ndb:flex ndb:w-full ndb:items-center ndb:rounded-lg ndb:pr-1 ndb:transition ndb:hover:bg-zinc-200/60 ndb:dark:hover:bg-zinc-800/60"
                        :class="selected === inspectorLink.key ? 'ndb-inspector-active' : ''"
                    >
                        <button
                            type="button"
                            :data-ndb-select-inspector="inspectorLink.key"
                            :aria-current="selected === inspectorLink.key ? 'page' : null"
                            :aria-label="inspectorLink.label"
                            aria-description="Drag to reorder. On touch screens, hold before dragging. Shift and arrow keys also reorder."
                            @click="<?php echo e($mobile ? 'inspector.openInspectorFromToolbar(inspectorLink.key)' : 'inspector.selectInspector(inspectorLink.key)'); ?>"
                            <?php if($mobile): ?> role="menuitem" <?php endif; ?>
                            @keydown.shift.arrow-up.prevent.stop="moveInspector(inspectorLink.key, -1)"
                            @keydown.shift.arrow-down.prevent.stop="moveInspector(inspectorLink.key, 1)"
                            class="<?php echo e($mobile ? 'ndb:h-11 ndb:text-sm' : 'ndb:h-9 ndb:text-xs'); ?> ndb:flex ndb:min-w-0 ndb:flex-1 ndb:items-center ndb:gap-2 ndb:rounded-lg ndb:px-2.5 ndb:text-left ndb:font-semibold ndb:cursor-grab ndb:active:cursor-grabbing ndb:transition ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500"
                            :class="selected === inspectorLink.key
                                ? ''
                                : 'ndb:text-zinc-600 ndb:hover:text-zinc-950 ndb:dark:text-zinc-400 ndb:dark:hover:text-white'"
                        >
                            <span class="ndb-inspector-label ndb:truncate" x-text="inspectorLink.label"></span>
                            <span class="ndb:ml-auto ndb:flex ndb:h-7 ndb:shrink-0 ndb:items-center ndb:gap-1.5">
                                <span
                                    x-show.important="inspectorLink.count !== null"
                                    class="ndb-inspector-count ndb:inline-flex ndb:items-center ndb:text-xs ndb:leading-none ndb:tabular-nums"
                                    :class="selected === inspectorLink.key ? '' : 'ndb:text-zinc-400'"
                                    x-text="inspectorLink.count"
                                ></span>
                            </span>
                        </button>
                        <button
                            type="button"
                            x-sort:ignore
                            :data-ndb-toggle-favorite="inspectorLink.key"
                            <?php if($mobile): ?>
                                role="menuitemcheckbox"
                                :aria-checked="isFavorite(inspectorLink.key)"
                            <?php else: ?>
                                :aria-pressed="isFavorite(inspectorLink.key)"
                            <?php endif; ?>
                            :aria-label="(isFavorite(inspectorLink.key) ? 'Remove ' : 'Add ') +
                            inspectorLink.label +
                            (isFavorite(inspectorLink.key) ? ' from favorites' : ' to favorites')"
                            :title="isFavorite(inspectorLink.key) ? 'Remove from favorites' : 'Add to favorites'"
                            @click.stop="inspector.toggleFavorite(inspectorLink.key)"
                            class="<?php echo e($mobile ? 'ndb:size-11' : 'ndb:size-7 ndb:sm:opacity-0 ndb:sm:group-focus-within:opacity-100 ndb:sm:group-hover:opacity-100'); ?> ndb-star-button ndb:inline-flex ndb:items-center ndb:justify-center ndb:rounded-lg ndb:text-zinc-400 ndb:transition ndb:hover:scale-105 ndb:hover:text-blue-600 ndb:focus-visible:opacity-100 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-1 ndb:focus-visible:outline-blue-500 ndb:dark:text-zinc-500 ndb:dark:hover:text-blue-300"
                            :class="isFavorite(inspectorLink.key) || selected === inspectorLink.key
                                ? 'ndb:sm:opacity-100'
                                : ''"
                        >
                            <span
                                x-show.important="! isFavorite(inspectorLink.key)"
                                class="ndb-inspector-star-outline ndb:flex ndb:items-center ndb:justify-center ndb:leading-none"
                                ><?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'star','class' => 'ndb:size-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'star','class' => 'ndb:size-3.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?></span>
                            <span
                                x-show.important="isFavorite(inspectorLink.key)"
                                class="ndb:flex ndb:items-center ndb:justify-center ndb:leading-none"
                                ><?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'star-filled','class' => 'ndb-favorite-star ndb:size-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'star-filled','class' => 'ndb-favorite-star ndb:size-3.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?></span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/inspector-navigation.blade.php ENDPATH**/ ?>