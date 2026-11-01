<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($retrievalCount > 0): ?>
    <section
        data-ndb-model-records
        class="ndb:border-l-0 ndb:bg-transparent ndb:p-0 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white"
    >
        <?php if (isset($component)) { $__componentOriginal6dee6bb30419c17b6c0cfe96809a50cc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6dee6bb30419c17b6c0cfe96809a50cc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-explanation','data' => ['title' => 'How this model was loaded','description' => 'Retrieved counts each load of a record. If it exceeds 1, check whether the repeated loads are expected.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-explanation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'How this model was loaded','description' => 'Retrieved counts each load of a record. If it exceeds 1, check whether the repeated loads are expected.']); ?>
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
            <div class="ndb:hidden ndb:grid-cols-[5rem_4.5rem_minmax(0,1fr)] ndb:gap-3 ndb:border-b ndb:border-zinc-200/90 ndb:py-2 ndb:text-xs ndb:font-semibold ndb:text-zinc-400 ndb:dark:border-zinc-800 ndb:sm:grid">
                <span>Identifier</span>
                <span class="ndb:text-right">Retrieved</span>
                <span>Source</span>
            </div>

            <div class="ndb:divide-y ndb:divide-zinc-200/90 ndb:dark:divide-zinc-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $group['records'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $recordSource = $record['sources'][0]['callsite'] ?? null;
                        $recordSourceCopy = $sourceCopy($recordSource);
                        $recordLoads = (int) ($record['loads'] ?? 0);
                        $recordKey = $record['key'] ?? null;
                        $recordSources = array_values($record['sources'] ?? []);
                        $hiddenRecordSources = (int) ($record['hidden_source_count'] ?? 0);
                    ?>
                    <article
                        data-ndb-model-record
                        data-ndb-model-record-retrievals="<?php echo e($recordLoads); ?>"
                        class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:border-l-0 ndb:bg-transparent ndb:px-0 ndb:py-2.5 ndb:text-xs ndb:text-zinc-950 ndb:dark:text-white ndb:sm:grid-cols-[5rem_4.5rem_minmax(0,1fr)] ndb:sm:items-center ndb:sm:gap-3"
                    >
                        <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'ndb:min-w-0 ndb:break-all ndb:text-sm ndb:font-semibold',
                            'ndb:font-mono ndb:tabular-nums' => is_numeric($recordKey),
                        ]); ?>">
                            <?php echo e((string) $recordKey); ?>

                        </p>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'ndb:text-sm ndb:font-semibold ndb:tabular-nums ndb:sm:text-right',
                            'ndb:text-amber-700 ndb:dark:text-amber-300' => $recordLoads > 1,
                            'ndb:text-zinc-600 ndb:dark:text-zinc-300' => $recordLoads === 1,
                        ]); ?>">
                            <span class="ndb:text-zinc-400 ndb:sm:hidden">Retrieved </span
                            ><?php echo e(number_format($recordLoads)); ?>

                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recordSourceCopy !== null): ?>
                            <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copy' => $recordSourceCopy,'title' => $sourceTitle($recordSource),'class' => 'ndb:justify-self-start ndb:text-zinc-500 ndb:dark:text-zinc-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recordSourceCopy),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sourceTitle($recordSource)),'class' => 'ndb:justify-self-start ndb:text-zinc-500 ndb:dark:text-zinc-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <span class="ndb:sm:hidden">Source </span><?php echo e($sourceShortLabel($recordSource)); ?>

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

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($recordSources) > 1 || $hiddenRecordSources > 0 || (int) ($record['unknown_source_count'] ?? 0) > 0): ?>
                            <?php if (isset($component)) { $__componentOriginal894deb4b8732b01bfcbe177ea68db4c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal894deb4b8732b01bfcbe177ea68db4c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-disclosure','data' => ['label' => 'Record sources','dataNdbModelRecordSources' => true,'class' => 'ndb:sm:col-span-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-disclosure'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Record sources','data-ndb-model-record-sources' => true,'class' => 'ndb:sm:col-span-3']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                 <?php $__env->slot('count', null, []); ?> <?php echo e(count($recordSources)); ?> <?php $__env->endSlot(); ?>
                                <ul class="ndb:list-none ndb:space-y-3 ndb:p-0">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recordSources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $retainedSource): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php
                                            $retainedCallsite = $retainedSource['callsite'] ?? null;
                                            $retainedSourceCopy = $sourceCopy($retainedCallsite);
                                        ?>
                                        <li class="ndb:flex ndb:min-w-0 ndb:flex-wrap ndb:items-baseline ndb:justify-between ndb:gap-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($retainedSourceCopy !== null): ?>
                                                <?php if (isset($component)) { $__componentOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8a16ba1a66e19a9e0653182cdf5d57a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-source-link','data' => ['copy' => $retainedSourceCopy,'title' => $sourceTitle($retainedCallsite),'class' => 'ndb:min-w-0 ndb:break-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-source-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($retainedSourceCopy),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sourceTitle($retainedCallsite)),'class' => 'ndb:min-w-0 ndb:break-all']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($retainedSourceCopy); ?> <?php echo $__env->renderComponent(); ?>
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
                                                <span class="ndb:text-sm ndb:text-zinc-500 ndb:dark:text-zinc-400">Source unavailable</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <span class="ndb:shrink-0 ndb:text-xs ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                                <?php echo e($formatActivity((int) ($retainedSource['retrieval_count'] ?? 0), (int) ($retainedSource['change_count'] ?? 0))); ?>

                                            </span>
                                        </li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hiddenRecordSources > 0): ?>
                                    <p class="ndb:mt-3 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                        Showing <?php echo e(count($recordSources)); ?> of <?php echo e(number_format((int) ($record['source_count'] ?? count($recordSources)))); ?> retained
                                        sources.
                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int) ($record['unknown_source_count'] ?? 0) > 0): ?>
                                    <p class="ndb:mt-3 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                                        <?php echo e(number_format((int) $record['unknown_source_count'])); ?> retrievals had no
                                        application source.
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
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unidentifiedCount > 0): ?>
                    <article
                        data-ndb-model-missing-identifiers
                        class="ndb:grid ndb:min-w-0 ndb:gap-2 ndb:border-l-0 ndb:bg-transparent ndb:px-0 ndb:py-2.5 ndb:sm:grid-cols-[5rem_4.5rem_minmax(0,1fr)] ndb:sm:items-center ndb:sm:gap-3"
                    >
                        <p class="ndb:text-xs ndb:font-semibold">—</p>
                        <span class="ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-600 ndb:dark:text-zinc-300 ndb:sm:text-right">
                            <span class="ndb:text-zinc-400 ndb:sm:hidden">Retrieved </span
                            ><?php echo e(number_format($unidentifiedCount)); ?>

                        </span>
                        <span class="ndb:text-xs ndb:text-zinc-400">—</span>
                    </article>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int) ($group['hidden_record_count'] ?? 0) > 0): ?>
            <p data-ndb-model-record-limit class="ndb:mt-2 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">
                Showing <?php echo e(number_format(count($group['records']))); ?> of <?php echo e(number_format($recordCount)); ?> identified
                records.
            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unidentifiedCount > 0): ?>
            <p
                data-ndb-model-unidentified
                class="ndb:mt-2 ndb:text-xs ndb:leading-5 ndb:text-zinc-500 ndb:dark:text-zinc-400"
            >
                A dash means the model identifier was unavailable. These retrievals are excluded from the reload count.
            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\models\records.blade.php ENDPATH**/ ?>