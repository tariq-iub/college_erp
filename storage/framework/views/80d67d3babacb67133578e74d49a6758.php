<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($writeOperations !== []): ?>
    <section
        data-ndb-model-write-table
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white',
            'ndb:mt-3 ndb:sm:mt-5' => $retrievalCount > 0,
        ]); ?>"
    >
        <?php if (isset($component)) { $__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-explanation','data' => ['title' => 'How this model changed','description' => 'Each row is one completed write. If a write is unexpected, inspect its changed fields and application source.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-explanation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'How this model changed','description' => 'Each row is one completed write. If a write is unexpected, inspect its changed fields and application source.']); ?>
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

        <div class="ndb:mt-3 ndb:border-y ndb:border-zinc-200/90 ndb:dark:border-zinc-800">
            <div class="ndb:hidden ndb:grid-cols-[6rem_4rem_minmax(0,1fr)] ndb:gap-3 ndb:border-b ndb:border-zinc-200/90 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:dark:border-zinc-800 ndb:sm:grid">
                <span>Operation</span>
                <span>Record</span>
                <span>Source</span>
            </div>

            <div class="ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $writeOperations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $writeKey = $operation['key'] ?? null;
                        $writeSource = $operation['callsite'] ?? null;
                        $writeSourceCopy = $sourceCopy($writeSource);
                        $changedFields = is_array($operation['changes'] ?? null) ? $operation['changes'] : [];
                    ?>
                    <article
                        data-ndb-model-write-operation
                        class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:border-l-0 ndb:bg-transparent ndb:px-0 ndb:py-2.5 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white ndb:sm:grid-cols-[6rem_4rem_minmax(0,1fr)] ndb:sm:items-center ndb:sm:gap-3"
                    >
                        <span class="ndb:text-xs ndb:font-semibold">
                            <span class="ndb:text-zinc-400 ndb:sm:hidden">Operation </span
                            ><?php echo e($formatEvent((string) ($operation['event'] ?? 'changed'))); ?>

                        </span>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'ndb:min-w-0 ndb:break-all ndb:text-sm ndb:font-semibold',
                            'ndb:font-mono ndb:tabular-nums' => is_numeric($writeKey),
                        ]); ?>">
                            <span class="ndb:font-sans ndb:text-zinc-400 ndb:sm:hidden">Record </span
                            ><?php echo e($writeKey === null || $writeKey === '' ? '—' : (string) $writeKey); ?>

                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($writeSourceCopy !== null): ?>
                            <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copy' => $writeSourceCopy,'title' => $sourceTitle($writeSource),'class' => 'ndb:justify-self-start ndb:text-zinc-500 ndb:dark:text-zinc-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($writeSourceCopy),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sourceTitle($writeSource)),'class' => 'ndb:justify-self-start ndb:text-zinc-500 ndb:dark:text-zinc-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <span class="ndb:sm:hidden">Source </span><?php echo e($sourceShortLabel($writeSource)); ?>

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
                        <?php else: ?>
                            <span class="ndb:text-xs ndb:text-zinc-400">—</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-disclosure','data' => ['label' => 'Changed fields','dataNdbModelWriteDetails' => true,'class' => 'ndb:sm:col-span-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-disclosure'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Changed fields','data-ndb-model-write-details' => true,'class' => 'ndb:sm:col-span-3']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                             <?php $__env->slot('count', null, []); ?> <?php echo e(count($changedFields)); ?> <?php $__env->endSlot(); ?>
                            <?php if (isset($component)) { $__componentOriginala997676f7d8942d186bc06b3f0cf4c61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-facts','data' => ['layout' => 'inline','bordered' => false,'class' => 'ndb:mb-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['layout' => 'inline','bordered' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'ndb:mb-3']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <?php if (isset($component)) { $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-fact','data' => ['label' => 'From request start']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-fact'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'From request start']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                     <?php $__env->slot('value', null, ['data-ndb-model-write-time' => true,'class' => 'ndb:tabular-nums']); ?> 
                                        <?php echo e(is_numeric($operation['at_ms'] ?? null) ? '+'.\NewDebugBar\Support\DurationFormatter::format($operation['at_ms']) : 'Not captured'); ?>

                                     <?php $__env->endSlot(); ?>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $attributes = $__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__attributesOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d)): ?>
<?php $component = $__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d; ?>
<?php unset($__componentOriginal1f8f6b43d652122fb5a7ba6f5acfa21d); ?>
<?php endif; ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala997676f7d8942d186bc06b3f0cf4c61)): ?>
<?php $attributes = $__attributesOriginala997676f7d8942d186bc06b3f0cf4c61; ?>
<?php unset($__attributesOriginala997676f7d8942d186bc06b3f0cf4c61); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala997676f7d8942d186bc06b3f0cf4c61)): ?>
<?php $component = $__componentOriginala997676f7d8942d186bc06b3f0cf4c61; ?>
<?php unset($__componentOriginala997676f7d8942d186bc06b3f0cf4c61); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($changedFields !== []): ?>
                                <?php if (isset($component)) { $__componentOriginal883a85a8db43a4e19505799dd4af2e49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal883a85a8db43a4e19505799dd4af2e49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-evidence','data' => ['language' => 'json','dataNdbModelChangedFields' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-evidence'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['language' => 'json','data-ndb-model-changed-fields' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                     <?php $__env->slot('value', null, []); ?> 
                                        <?php echo e(json_encode($changedFields, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)); ?>

                                     <?php $__env->endSlot(); ?>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal883a85a8db43a4e19505799dd4af2e49)): ?>
<?php $attributes = $__attributesOriginal883a85a8db43a4e19505799dd4af2e49; ?>
<?php unset($__attributesOriginal883a85a8db43a4e19505799dd4af2e49); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal883a85a8db43a4e19505799dd4af2e49)): ?>
<?php $component = $__componentOriginal883a85a8db43a4e19505799dd4af2e49; ?>
<?php unset($__componentOriginal883a85a8db43a4e19505799dd4af2e49); ?>
<?php endif; ?>
                            <?php else: ?>
                                <p class="ndb:text-sm ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                    No changed field values were retained for this write.
                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hiddenWriteCount > 0): ?>
            <p class="ndb:mt-2 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                Showing <?php echo e(number_format(count($writeOperations))); ?> of <?php echo e(number_format($changeCount)); ?> writes.
            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\models\writes.blade.php ENDPATH**/ ?>