<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => null,
    'language' => 'json',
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
    'label' => null,
    'language' => 'json',
    'wrap' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section data-ndb-inspector-evidence <?php echo e($attributes->class('ndb:min-w-0')); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label !== null || isset($aside)): ?>
        <div class="ndb:mb-2 ndb:flex ndb:items-center ndb:justify-between ndb:gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label !== null): ?>
                <h4 class="ndb:text-sm ndb:font-semibold"><?php echo e($label); ?></h4>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($aside)): ?>
                <div class="ndb:shrink-0"><?php echo e($aside); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalaeed08cb527b9a3c3572468fd59ec861 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.code-block','data' => ['language' => $language,'wrap' => $wrap,'codeAttributes' => $value->attributes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::code-block'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($language),'wrap' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($wrap),'code-attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($value->attributes)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($value); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $attributes = $__attributesOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__attributesOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861)): ?>
<?php $component = $__componentOriginalaeed08cb527b9a3c3572468fd59ec861; ?>
<?php unset($__componentOriginalaeed08cb527b9a3c3572468fd59ec861); ?>
<?php endif; ?>
</section>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\inspector-evidence.blade.php ENDPATH**/ ?>