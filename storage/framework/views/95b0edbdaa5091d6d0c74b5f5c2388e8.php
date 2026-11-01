<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['placement']));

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

foreach (array_filter((['placement']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $isTop = str_starts_with($placement, 'top');
    $isLeft = str_ends_with($placement, '-left');
    $isRight = str_ends_with($placement, '-right');
    $isCorner = $isLeft || $isRight;
?>

<div
    aria-hidden="true"
    data-ndb-toolbar-anchor="<?php echo e($placement); ?>"
    :data-ndb-active="toolbarDragging && toolbarDragTarget === '<?php echo e($placement); ?>'"
    <?php if(! $isCorner): ?>
        :style="{
            width: toolbarPreviewWidth('<?php echo e($placement); ?>') + 'px',
            height: toolbarPreviewHeight('<?php echo e($placement); ?>') + 'px',
        }"
    <?php endif; ?>
    :class="
        toolbarDragging && toolbarDragTarget === '<?php echo e($placement); ?>'
            ? 'ndb:scale-100 ndb:opacity-100'
            : 'ndb:scale-[0.985] ndb:opacity-0'
    "
    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'ndb:pointer-events-none ndb:fixed ndb:transition-[opacity,transform] ndb:duration-[180ms] ndb:ease-out',
        'ndb:size-56 ndb:rounded-full ndb:bg-[radial-gradient(circle,rgba(99,102,241,0.24)_0%,rgba(99,102,241,0.14)_38%,rgba(99,102,241,0.05)_58%,transparent_78%)] ndb:dark:bg-[radial-gradient(circle,rgba(129,140,248,0.3)_0%,rgba(99,102,241,0.17)_40%,rgba(79,70,229,0.06)_60%,transparent_80%)]' => $isCorner,
        'ndb:rounded-[18px] ndb:border ndb:border-indigo-400/50 ndb:bg-indigo-500/10 ndb:shadow-[inset_0_0_0_1px_rgba(99,102,241,0.08),0_12px_40px_-20px_rgba(79,70,229,0.55)]' => ! $isCorner,
        'ndb:top-0' => $isCorner && $isTop,
        'ndb:bottom-0' => $isCorner && ! $isTop,
        'ndb:left-0 ndb:-translate-x-1/2' => $isLeft,
        'ndb:right-0 ndb:translate-x-1/2' => $isRight,
        'ndb:-translate-y-1/2' => $isCorner && $isTop,
        'ndb:translate-y-1/2' => $isCorner && ! $isTop,
        'ndb:top-3' => ! $isCorner && $isTop,
        'ndb:bottom-3' => ! $isCorner && ! $isTop,
        'ndb:left-1/2 ndb:-translate-x-1/2' => ! $isCorner,
    ]); ?>"
></div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\src/../resources/views/components/toolbar-anchor-preview.blade.php ENDPATH**/ ?>