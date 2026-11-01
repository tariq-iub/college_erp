<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'frames',
    'emptyLabel' => 'No application stack was captured.',
    'showHeading' => true,
    'title' => 'Application stack',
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
    'frames',
    'emptyLabel' => 'No application stack was captured.',
    'showHeading' => true,
    'title' => 'Application stack',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section
    data-ndb-inspector-stack
    <?php echo e($attributes->class('ndb:mt-4 ndb:border-0 ndb:bg-transparent ndb:p-0 ndb:text-inherit ndb:sm:mt-5')); ?>

>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showHeading): ?>
        <div class="ndb:flex ndb:items-center ndb:justify-between ndb:gap-3 ndb:border-b ndb:border-zinc-200/90 ndb:pb-2 ndb:dark:border-zinc-800">
            <h4 class="ndb:text-xs ndb:font-bold ndb:text-zinc-800 ndb:dark:text-zinc-100"><?php echo e($title); ?></h4>
            <span
                x-show.important="(<?php echo e($frames); ?>).length > 0"
                class="ndb:text-xs ndb:font-medium ndb:text-zinc-400"
                x-text="(<?php echo e($frames); ?>).length + ((<?php echo e($frames); ?>).length === 1 ? ' frame' : ' frames')"
            ></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <template x-if="(<?php echo e($frames); ?>).length === 0">
        <p class="ndb:pt-3 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"><?php echo e($emptyLabel); ?></p>
    </template>
    <ol class="ndb:m-0 ndb:list-none ndb:divide-y ndb:divide-zinc-200/90 ndb:p-0 ndb:dark:divide-zinc-800">
        <template x-for="(frame, index) in <?php echo e($frames); ?>" :key="frame.file + ':' + frame.line + ':' + index">
            <li class="ndb:flex ndb:min-w-0 ndb:items-start ndb:gap-3 ndb:py-2.5 ndb:sm:py-3">
                <span
                    class="ndb:flex ndb:size-6 ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-md ndb:bg-zinc-100 ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-500 ndb:dark:bg-zinc-800 ndb:dark:text-zinc-400"
                    x-text="index + 1"
                ></span>
                <span class="ndb:min-w-0 ndb:flex-1">
                    <code
                        class="ndb:block ndb:truncate ndb:font-mono ndb:text-xs ndb:font-semibold ndb:leading-5 ndb:text-zinc-700 ndb:dark:text-zinc-200"
                        x-text="frame.function || 'Application call'"
                    ></code>
                    <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['class' => 'ndb:mt-0.5','copyExpression' => 'frame.file + \':\' + frame.line',':ariaLabel' => '\'Copy source \' + frame.file + \':\' + frame.line']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ndb:mt-0.5','copy-expression' => 'frame.file + \':\' + frame.line',':aria-label' => '\'Copy source \' + frame.file + \':\' + frame.line']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('value', null, ['x-text' => 'frame.file + \':\' + frame.line']); ?>  <?php $__env->endSlot(); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $attributes = $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a)): ?>
<?php $component = $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a; ?>
<?php unset($__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a); ?>
<?php endif; ?>
                </span>
            </li>
        </template>
    </ol>
</section>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-stack.blade.php ENDPATH**/ ?>