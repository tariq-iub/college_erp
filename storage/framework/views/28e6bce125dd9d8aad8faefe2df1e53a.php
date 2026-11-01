
<?php if (isset($component)) { $__componentOriginal7e9227a933f4339232c087e6496da31f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7e9227a933f4339232c087e6496da31f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.query-inspector','data' => ['inspector' => $inspector,'queryExplains' => $queryExplains,'queryExplainErrors' => $queryExplainErrors]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::query-inspector'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inspector' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($inspector),'query-explains' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($queryExplains),'query-explain-errors' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($queryExplainErrors)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7e9227a933f4339232c087e6496da31f)): ?>
<?php $attributes = $__attributesOriginal7e9227a933f4339232c087e6496da31f; ?>
<?php unset($__attributesOriginal7e9227a933f4339232c087e6496da31f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7e9227a933f4339232c087e6496da31f)): ?>
<?php $component = $__componentOriginal7e9227a933f4339232c087e6496da31f; ?>
<?php unset($__componentOriginal7e9227a933f4339232c087e6496da31f); ?>
<?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\queries.blade.php ENDPATH**/ ?>