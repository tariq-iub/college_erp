<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item', 'index']));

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

foreach (array_filter((['item', 'index']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $fieldCount = count($item['fields'] ?? []);
    $failureLabel = $fieldCount.' '.\Illuminate\Support\Str::plural('field', $fieldCount).' failed validation';
    $fromPreviousRequest = (bool) ($item['from_previous_request'] ?? false);
    $sessionExplanation = "These messages came from Laravel's session, usually after a redirect. Failed rules and source code are not available on this request.";
    $callsite = is_array($item['callsite'] ?? null) ? $item['callsite'] : null;
    $responseStatus = isset($item['response_status']) ? (int) $item['response_status'] : null;
    $responseLabel = $responseStatus !== null && $responseStatus >= 300 && $responseStatus < 400
        ? 'Redirect '.$responseStatus
        : ($responseStatus === null ? null : 'Response '.$responseStatus);
?>

<article data-ndb-validation-item="<?php echo e($index); ?>" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'validation-'.e($index).''; ?>wire:key="validation-<?php echo e($index); ?>" class="ndb:min-w-0">
    <header class="ndb:flex ndb:flex-col ndb:items-start ndb:gap-2 ndb:p-3 ndb:sm:flex-row ndb:sm:gap-3 ndb:sm:p-4">
        <div class="ndb:min-w-0 ndb:flex-1">
            <h3 class="ndb:text-sm ndb:font-bold"><?php echo e($failureLabel); ?></h3>
            <p class="ndb:mt-0.5 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                <?php echo e($fromPreviousRequest ? 'Carried from the previous request.' : ($item['exception_message'] ?? 'Laravel rejected the submitted data.')); ?>

            </p>
        </div>
        <div class="ndb:flex ndb:w-full ndb:max-w-full ndb:flex-wrap ndb:gap-x-3 ndb:gap-y-1 ndb:text-xs ndb:font-semibold ndb:text-zinc-500 ndb:sm:w-auto ndb:dark:text-zinc-400">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($fromPreviousRequest): ?>
                <span class="ndb:text-amber-700 ndb:dark:text-amber-300">Previous request</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span><?php echo e($item['error_bag']); ?> bag</span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($item['exception_status'] ?? null) !== null): ?>
                <span class="ndb:tabular-nums">Validation <?php echo e($item['exception_status']); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($responseLabel !== null): ?>
                <span class="ndb:tabular-nums"><?php echo e($responseLabel); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($callsite !== null): ?>
        <div class="ndb:border-t ndb:border-zinc-200/90 ndb:px-3 ndb:py-2.5 ndb:sm:px-4 ndb:dark:border-zinc-800">
            <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['dataNdbValidationCallsite' => ''.e($index).'','copy' => $callsite['file'].':'.$callsite['line'],'ariaLabel' => 'Copy validation source']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-validation-callsite' => ''.e($index).'','copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($callsite['file'].':'.$callsite['line']),'aria-label' => 'Copy validation source']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php echo e($callsite['file']); ?>:<?php echo e($callsite['line']); ?>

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
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div
        role="table"
        aria-label="<?php echo e($failureLabel); ?>"
        data-ndb-validation-table
        class="ndb:border-t ndb:border-zinc-200/90 ndb:dark:border-zinc-800"
    >
        <div
            role="row"
            data-ndb-validation-table-header
            class="ndb:hidden ndb:grid-cols-[minmax(8rem,0.8fr)_minmax(14rem,2fr)_minmax(9rem,1fr)] ndb:gap-4 ndb:border-b ndb:border-zinc-200/90 ndb:bg-zinc-50/75 ndb:px-4 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:dark:border-zinc-800 ndb:dark:bg-zinc-900/55 ndb:sm:grid"
        >
            <span role="columnheader" data-ndb-validation-column="field">Field</span>
            <span role="columnheader" data-ndb-validation-column="message">Message</span>
            <span role="columnheader" data-ndb-validation-column="rules">Failed rules</span>
        </div>

        <div role="rowgroup" class="ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $rules = (array) ($item['rules'][$field] ?? []);
                    $messages = (array) ($item['messages'][$field] ?? []);
                ?>
                <div
                    role="row"
                    data-ndb-validation-field-row="<?php echo e($field); ?>"
                    class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:px-3 ndb:py-3 ndb:sm:grid-cols-[minmax(8rem,0.8fr)_minmax(14rem,2fr)_minmax(9rem,1fr)] ndb:sm:gap-4 ndb:sm:px-4"
                >
                    <div role="cell" data-ndb-validation-field="<?php echo e($field); ?>" class="ndb:min-w-0">
                        <span
                            data-ndb-validation-mobile-label
                            class="ndb:mb-1 ndb:block ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:sm:hidden"
                        >Field</span>
                        <code class="ndb:block ndb:break-words ndb:text-xs ndb:font-bold"><?php echo e($field); ?></code>
                    </div>

                    <div role="cell" data-ndb-validation-messages="<?php echo e($field); ?>" class="ndb:min-w-0">
                        <span
                            data-ndb-validation-mobile-label
                            class="ndb:mb-1 ndb:block ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:sm:hidden"
                        >Message</span>
                        <ul class="ndb:m-0 ndb:list-none ndb:space-y-1 ndb:p-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li
                                    data-ndb-validation-message="<?php echo e($field); ?>"
                                    class="ndb:text-xs ndb:font-medium ndb:leading-5"
                                >
                                    <?php echo e($message); ?>

                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <li class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                    No validation message was returned.
                                </li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    </div>

                    <div role="cell" data-ndb-validation-rules="<?php echo e($field); ?>" class="ndb:min-w-0">
                        <span
                            data-ndb-validation-mobile-label
                            class="ndb:mb-1 ndb:block ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:sm:hidden"
                        >Failed rules</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rules !== []): ?>
                            <div class="ndb:flex ndb:flex-wrap ndb:gap-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <code class="ndb:rounded-md ndb:bg-zinc-100 ndb:px-1.5 ndb:py-0.5 ndb:font-mono ndb:text-xs ndb:font-semibold ndb:text-zinc-700 ndb:dark:bg-zinc-900 ndb:dark:text-zinc-300"><?php echo e($rule); ?></code>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span class="ndb:text-xs ndb:text-zinc-400">Not captured</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($fromPreviousRequest): ?>
        <?php if (isset($component)) { $__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-explanation','data' => ['title' => 'Why rules and source may be missing','description' => $sessionExplanation,'class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:px-3 ndb:py-3 ndb:sm:px-4 ndb:dark:border-zinc-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-explanation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Why rules and source may be missing','description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sessionExplanation),'class' => 'ndb:border-t ndb:border-zinc-200/90 ndb:px-3 ndb:py-3 ndb:sm:px-4 ndb:dark:border-zinc-800']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc)): ?>
<?php $attributes = $__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc; ?>
<?php unset($__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc)): ?>
<?php $component = $__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc; ?>
<?php unset($__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</article>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\validation-entry.blade.php ENDPATH**/ ?>