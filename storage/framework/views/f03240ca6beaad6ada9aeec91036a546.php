<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'frames',
    'columns' => 1,
    'emptyLabel' => 'No application stack was captured.',
    'title' => null,
    'resetOn' => null,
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
    'columns' => 1,
    'emptyLabel' => 'No application stack was captured.',
    'title' => null,
    'resetOn' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $columnClasses = match ((int) $columns) {
        1 => 'ndb:grid-cols-1',
        2 => 'ndb:grid-cols-1 ndb:@2xl:grid-cols-2',
        default => throw new \InvalidArgumentException("Unsupported inspector source panel column count [{$columns}]."),
    };
?>

<section data-ndb-inspector-source-panel <?php echo e($attributes->class('ndb:p-3 ndb:sm:p-4')); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($title !== null || isset($actions)): ?>
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:mb-3 ndb:flex ndb:items-center ndb:gap-3',
            'ndb:justify-between' => $title !== null && isset($actions),
            'ndb:justify-end' => $title === null && isset($actions),
        ]); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($title !== null): ?>
                <h4 class="ndb:text-sm ndb:font-semibold ndb:text-zinc-800 ndb:dark:text-zinc-100"><?php echo e($title); ?></h4>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($actions)): ?>
                <div <?php echo e($actions->attributes->class('ndb:shrink-0')); ?>><?php echo e($actions); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <dl class="ndb:grid ndb:min-w-0 ndb:gap-x-6 ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800 <?php echo e($columnClasses); ?>">
        <?php echo e($slot); ?>

    </dl>

    <template x-if="(<?php echo e($frames); ?>).length > 0">
        <?php if (isset($component)) { $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-disclosure','data' => ['label' => 'Application stack','resetOn' => $resetOn]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-disclosure'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Application stack','reset-on' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($resetOn)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('count', null, ['x-text' => '('.e($frames).').length + (('.e($frames).').length === 1 ? \' frame\' : \' frames\')']); ?>  <?php $__env->endSlot(); ?>
            <?php if (isset($component)) { $__componentOriginalf04133c358fae97232ac0fe84d2922bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf04133c358fae97232ac0fe84d2922bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-stack','data' => ['frames' => $frames,'emptyLabel' => $emptyLabel,'showHeading' => false,'class' => 'ndb:mt-0 ndb:sm:mt-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-stack'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frames' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($frames),'empty-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($emptyLabel),'show-heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'ndb:mt-0 ndb:sm:mt-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $attributes = $__attributesOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__attributesOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf04133c358fae97232ac0fe84d2922bb)): ?>
<?php $component = $__componentOriginalf04133c358fae97232ac0fe84d2922bb; ?>
<?php unset($__componentOriginalf04133c358fae97232ac0fe84d2922bb); ?>
<?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2)): ?>
<?php $attributes = $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2; ?>
<?php unset($__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal894deb4b8732b01bfcbe177ea68db4c2)): ?>
<?php $component = $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2; ?>
<?php unset($__componentOriginal894deb4b8732b01bfcbe177ea68db4c2); ?>
<?php endif; ?>
    </template>
</section>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-source-panel.blade.php ENDPATH**/ ?>