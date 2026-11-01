
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'icon', 'tone' => 'neutral', 'last' => false]));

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

foreach (array_filter((['label', 'icon', 'tone' => 'neutral', 'last' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $toneClasses = match ($tone) {
        'received' => 'ndb:text-slate-500 ndb:dark:text-slate-400',
        'matched' => 'ndb:text-violet-500/70 ndb:dark:text-violet-300/70',
        'success' => 'ndb:text-emerald-600/80 ndb:dark:text-emerald-400/75',
        'error' => 'ndb:text-red-600/80 ndb:dark:text-red-400/80',
        'neutral' => 'ndb:text-zinc-500 ndb:dark:text-zinc-400',
        default => throw new \InvalidArgumentException("Unsupported request stage tone [{$tone}]."),
    };
?>

<li <?php echo e($attributes->class([
        'ndb:grid ndb:grid-cols-[2rem_minmax(0,1fr)] ndb:gap-x-3 ndb:lg:grid-cols-[2.5rem_7rem_minmax(0,1fr)] ndb:lg:gap-x-5',
        'ndb:pb-8 ndb:lg:pb-10' => ! $last,
    ])); ?>>
    <div aria-hidden="true" class="ndb:relative ndb:col-start-1 ndb:row-start-1 ndb:row-end-4 ndb:lg:row-end-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($last)): ?>
            <span
                data-ndb-request-line
                class="ndb:absolute ndb:top-4 ndb:-bottom-12 ndb:left-1/2 ndb:w-px ndb:-translate-x-1/2 ndb:bg-zinc-200 ndb:lg:top-5 ndb:lg:-bottom-15 ndb:dark:bg-zinc-800"
            ></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span
            data-ndb-request-dot
            class="ndb:relative ndb:z-[1] ndb:grid ndb:size-8 ndb:place-items-center ndb:rounded-full ndb:bg-zinc-100 ndb:lg:size-10 ndb:dark:bg-zinc-900 <?php echo e($toneClasses); ?>"
        >
            <?php if (isset($component)) { $__componentOriginal1a86940927c1f3c928d70b3875d258ee = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1a86940927c1f3c928d70b3875d258ee = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-trace-icon','data' => ['name' => $icon,'class' => 'ndb:size-5 ndb:lg:size-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-trace-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'class' => 'ndb:size-5 ndb:lg:size-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1a86940927c1f3c928d70b3875d258ee)): ?>
<?php $attributes = $__attributesOriginal1a86940927c1f3c928d70b3875d258ee; ?>
<?php unset($__attributesOriginal1a86940927c1f3c928d70b3875d258ee); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1a86940927c1f3c928d70b3875d258ee)): ?>
<?php $component = $__componentOriginal1a86940927c1f3c928d70b3875d258ee; ?>
<?php unset($__componentOriginal1a86940927c1f3c928d70b3875d258ee); ?>
<?php endif; ?>
        </span>
    </div>

    <h3 class="ndb:col-start-2 ndb:row-start-1 ndb:flex ndb:h-8 ndb:items-center ndb:text-sm ndb:font-semibold ndb:leading-5 ndb:lg:h-10 ndb:lg:text-base">
        <?php echo e($label); ?>

    </h3>

    <div
        data-ndb-request-primary
        class="ndb:col-start-2 ndb:row-start-2 ndb:min-w-0 ndb:pt-2 ndb:text-base ndb:leading-7 ndb:lg:col-start-3 ndb:lg:row-start-1 ndb:lg:py-1.5 ndb:lg:text-lg"
    >
        <?php echo e($primary); ?>

    </div>

    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'ndb:col-start-2 ndb:row-start-3 ndb:min-w-0 ndb:pt-2 ndb:lg:col-start-3 ndb:lg:row-start-2 ndb:lg:pt-1',
        'ndb:border-b ndb:border-zinc-200/80 ndb:pb-6 ndb:dark:border-zinc-800/80' => ! $last,
    ]); ?>">
        <?php echo e($slot); ?>

    </div>
</li>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\request-step.blade.php ENDPATH**/ ?>