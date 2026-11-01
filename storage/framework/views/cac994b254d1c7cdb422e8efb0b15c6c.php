
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['group', 'index']));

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

foreach (array_filter((['group', 'index']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $shortName = class_basename($group['model']);
    $retrievalCount = (int) ($group['load_count'] ?? 0);
    $changeCount = (int) ($group['change_count'] ?? 0);
    $repeatCount = (int) ($group['repeated_load_count'] ?? 0);
    $connection = is_string($group['connection'] ?? null) && $group['connection'] !== '' ? $group['connection'] : '—';
    $table = is_string($group['table'] ?? null) && $group['table'] !== '' ? $group['table'] : '—';
?>

<button
    type="button"
    data-ndb-model-group
    data-ndb-model-index="<?php echo e($index); ?>"
    data-ndb-model-short-name="<?php echo e($shortName); ?>"
    data-ndb-model-sort-name="<?php echo e(\Illuminate\Support\Str::lower($shortName)); ?>"
    data-ndb-model-sort-retrieved="<?php echo e($retrievalCount); ?>"
    data-ndb-model-sort-writes="<?php echo e($changeCount); ?>"
    data-ndb-model-sort-reloads="<?php echo e($repeatCount); ?>"
    data-ndb-model-search-value="<?php echo e(\Illuminate\Support\Str::lower($group['model'].' '.$connection.' '.$table)); ?>"
    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'model-group-'.e($index).''; ?>wire:key="model-group-<?php echo e($index); ?>"
    aria-controls="newdebugbar-model-detail"
    @click="selectModelGroup(<?php echo e($index); ?>)"
    :aria-pressed="modelSelected === <?php echo e($index); ?>"
    :class="modelSelected === <?php echo e($index); ?>

        ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
        : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
    class="ndb:grid ndb:h-auto ndb:w-full ndb:min-w-0 ndb:cursor-pointer ndb:grid-cols-[minmax(0,1fr)_auto] ndb:items-center ndb:gap-x-3 ndb:gap-y-1 ndb:border-l-0 ndb:bg-transparent ndb:px-3 ndb:py-2.5 ndb:text-left ndb:text-xs ndb:text-zinc-950 ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-white ndb:sm:grid-cols-[minmax(7rem,1fr)_3.5rem_2.75rem_3.75rem] ndb:sm:gap-x-2 ndb:sm:gap-y-2 ndb:sm:py-3"
>
    <span class="ndb:col-start-1 ndb:row-start-1 ndb:min-w-0">
        <span data-ndb-model-name class="ndb:block ndb:truncate ndb:text-xs ndb:font-bold"><?php echo e($shortName); ?></span>
        <span
            class="ndb:mt-0.5 ndb:block ndb:truncate ndb:text-xs ndb:text-zinc-400"
            title="<?php echo e($connection); ?> connection, <?php echo e($table); ?> table"
        >
            <?php echo e($connection); ?>, <?php echo e($table); ?>

        </span>
    </span>

    <span class="ndb:col-span-2 ndb:row-start-2 ndb:flex ndb:min-w-0 ndb:flex-wrap ndb:gap-x-4 ndb:gap-y-1 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400 ndb:sm:hidden">
        <span>
            <span class="ndb:text-zinc-400">Retrieved</span>
            <strong class="ndb:font-semibold ndb:tabular-nums ndb:text-zinc-700 ndb:dark:text-zinc-300"><?php echo e(number_format($retrievalCount)); ?></strong>
        </span>
        <span>
            <span class="ndb:text-zinc-400">Writes</span>
            <strong class="ndb:font-semibold ndb:tabular-nums ndb:text-zinc-700 ndb:dark:text-zinc-300"><?php echo e(number_format($changeCount)); ?></strong>
        </span>
        <span>
            <span class="ndb:text-zinc-400">Reloads</span>
            <strong
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'ndb:font-semibold ndb:tabular-nums',
                    'ndb:text-amber-700 ndb:dark:text-amber-300' => $repeatCount > 0,
                    'ndb:text-zinc-700 ndb:dark:text-zinc-300' => $repeatCount === 0,
                ]); ?>"
            ><?php echo e(number_format($repeatCount)); ?></strong>
        </span>
    </span>

    <span
        data-ndb-model-retrieved-column
        class="ndb:col-start-2 ndb:row-start-1 ndb:hidden ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-700 ndb:dark:text-zinc-300 ndb:sm:block"
    ><?php echo e(number_format($retrievalCount)); ?></span>
    <span
        data-ndb-model-write-column
        class="ndb:col-start-3 ndb:row-start-1 ndb:hidden ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-700 ndb:dark:text-zinc-300 ndb:sm:block"
    ><?php echo e(number_format($changeCount)); ?></span>
    <span
        data-ndb-model-extra-column
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:col-start-4 ndb:row-start-1 ndb:hidden ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:sm:block',
            'ndb:text-amber-700 ndb:dark:text-amber-300' => $repeatCount > 0,
            'ndb:text-zinc-500 ndb:dark:text-zinc-400' => $repeatCount === 0,
        ]); ?>"
    ><?php echo e(number_format($repeatCount)); ?></span>
</button>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\model-group.blade.php ENDPATH**/ ?>