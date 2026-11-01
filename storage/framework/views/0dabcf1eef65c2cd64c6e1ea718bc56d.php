<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'codeAttributes' => null,
    'language',
    'wrap' => true,
]));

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

foreach (array_filter(([
    'codeAttributes' => null,
    'language',
    'wrap' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php ($codeAttributes ??= new \Illuminate\View\ComponentAttributeBag); ?>

<pre <?php echo e($attributes->class(['ndb-code ndb-scrollbar ndb:m-0 ndb:min-w-0 ndb:overflow-x-auto ndb:rounded-lg ndb:bg-zinc-100 ndb:p-4 ndb:font-mono ndb:text-sm ndb:leading-6 ndb:text-zinc-700 ndb:dark:bg-zinc-950 ndb:dark:text-zinc-200', 'ndb:whitespace-pre-wrap ndb:break-words' => $wrap, 'ndb:whitespace-pre' => ! $wrap])); ?>><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($value)): ?><code data-ndb-language="<?php echo e($language); ?>" <?php echo e($value->attributes); ?>><?php echo e($value); ?></code><?php else: ?><code data-ndb-language="<?php echo e($language); ?>" <?php echo e($codeAttributes); ?>><?php echo e($slot); ?></code><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></pre>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\code-block.blade.php ENDPATH**/ ?>