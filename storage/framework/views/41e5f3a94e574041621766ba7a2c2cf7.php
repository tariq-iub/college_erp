<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'mode' => 'split',
    'frame' => 'card',
    'detailOpen' => 'false',
    'detailId' => null,
    'detailRef' => 'workspaceDetail',
    'detailLabel' => 'Selected item details',
    'backLabel' => 'Items',
    'closeAction' => '',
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
    'mode' => 'split',
    'frame' => 'card',
    'detailOpen' => 'false',
    'detailId' => null,
    'detailRef' => 'workspaceDetail',
    'detailLabel' => 'Selected item details',
    'backLabel' => 'Items',
    'closeAction' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $frameClass = match ($frame) {
        'card' => 'ndb:rounded-xl ndb:border ndb:border-zinc-200/90 ndb:dark:border-zinc-800',
        'top' => 'ndb:-mx-3 ndb:border-t ndb:border-zinc-200/90 ndb:sm:mx-0 ndb:dark:border-zinc-800',
        default => throw new \InvalidArgumentException("Unknown inspector workspace frame [{$frame}]."),
    };

    $workspaceClass = match ($mode) {
        'split' => "ndb:overflow-hidden ndb:bg-white/45 ndb:lg:grid ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:grid-cols-[minmax(18rem,0.72fr)_minmax(0,1.68fr)] ndb:dark:bg-zinc-950/35 {$frameClass}",
        'focus' => "ndb:min-h-0 ndb:min-w-0 ndb:flex-1 {$frameClass}",
        'stream' => "ndb:flex ndb:min-h-0 ndb:min-w-0 ndb:flex-1 ndb:flex-col ndb:overflow-hidden ndb:bg-white/45 ndb:dark:bg-zinc-950/35 {$frameClass}",
        default => throw new \InvalidArgumentException("Unknown inspector workspace mode [{$mode}]."),
    };

    if ($mode === 'focus' && (! is_string($detailId) || ! str_starts_with($detailId, 'newdebugbar'))) {
        throw new \InvalidArgumentException('Focused inspector workspaces require a namespaced detail ID.');
    }
?>

<div <?php echo e($attributes->class($workspaceClass)); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mode === 'focus'): ?>
        <div
            x-cloak
            x-show.important="! (<?php echo e($detailOpen); ?>)"
            data-ndb-inspector-focus-list
            <?php echo e($list->attributes->class('ndb:min-w-0')); ?>

        >
            <?php echo e($list); ?>

        </div>

        <section
            id="<?php echo e($detailId); ?>"
            x-cloak
            x-show.important="<?php echo e($detailOpen); ?>"
            x-ref="<?php echo e($detailRef); ?>"
            data-ndb-inspector-focus-detail
            aria-live="polite"
            aria-label="<?php echo e($detailLabel); ?>"
            tabindex="-1"
            <?php echo e($detail->attributes->class('ndb:@container ndb:min-w-0 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500')); ?>

        >
            <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['persistent' => true,'dataNdbInspectorFocusBack' => true,'@click' => ''.e($closeAction).'','label' => $backLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['persistent' => true,'data-ndb-inspector-focus-back' => true,'@click' => ''.e($closeAction).'','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($backLabel)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal12f0140d5c3064a6e97e1acc82652985)): ?>
<?php $attributes = $__attributesOriginal12f0140d5c3064a6e97e1acc82652985; ?>
<?php unset($__attributesOriginal12f0140d5c3064a6e97e1acc82652985); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal12f0140d5c3064a6e97e1acc82652985)): ?>
<?php $component = $__componentOriginal12f0140d5c3064a6e97e1acc82652985; ?>
<?php unset($__componentOriginal12f0140d5c3064a6e97e1acc82652985); ?>
<?php endif; ?>

            <?php echo e($detail); ?>

        </section>
    <?php elseif($mode === 'stream'): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($controls)): ?>
            <div <?php echo e($controls->attributes->class('ndb:border-b ndb:border-zinc-200/90 ndb:p-3 ndb:dark:border-zinc-800')); ?>>
                <?php echo e($controls); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?>
            <div <?php echo e($header->attributes->class('ndb:border-b ndb:border-zinc-200/90 ndb:dark:border-zinc-800')); ?>>
                <?php echo e($header); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($body)): ?>
            <div
                data-ndb-inspector-stream-body
                <?php echo e($body->attributes->class('ndb-scrollbar ndb:min-h-0 ndb:flex-1 ndb:overflow-y-auto')); ?>

            >
                <?php echo e($body); ?>

            </div>
        <?php else: ?>
            <div data-ndb-inspector-stream-body class="ndb-scrollbar ndb:min-h-0 ndb:flex-1 ndb:overflow-y-auto">
                <?php echo e($slot); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($empty)): ?>
            <div <?php echo e($empty->attributes->class('ndb:p-3')); ?>><?php echo e($empty); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php else: ?>
        <?php echo e($slot); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-workspace.blade.php ENDPATH**/ ?>