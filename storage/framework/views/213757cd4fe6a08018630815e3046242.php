<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['exception', 'index']));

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

foreach (array_filter((['exception', 'index']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<button
    type="button"
    data-ndb-exception-item="<?php echo e($index); ?>"
    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'exception-list-'.e($index).''; ?>wire:key="exception-list-<?php echo e($index); ?>"
    @click="selectException(<?php echo e($index); ?>)"
    :aria-pressed="selectedException === <?php echo e($index); ?>"
    :class="selectedException === <?php echo e($index); ?>

        ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
        : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
    class="ndb:block ndb:h-auto ndb:w-full ndb:min-w-0 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:sm:py-3"
>
    <code class="ndb:block ndb:min-w-0 ndb:truncate ndb:font-mono ndb:text-xs ndb:font-bold">
        <?php echo e($exception['class']); ?>

    </code>
    <span class="ndb:mt-1 ndb:block ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-semibold">
        <?php echo e($exception['message'] ?: 'No exception message'); ?>

    </span>
    <span class="ndb:mt-1 ndb:block ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
        <?php echo e($exception['file']); ?>:<?php echo e($exception['line']); ?>

    </span>
</button>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\exception-list-item.blade.php ENDPATH**/ ?>