
<?php
    $exceptions = array_values($inspector['payload']['items'] ?? []);
    $profileActionLabel = match ($profile['profile_type'] ?? 'http') {
        'http' => 'Open request',
        'queue' => 'Open worker',
        'artisan' => 'Open command',
        'test' => 'Open test run',
        default => 'Open runtime',
    };
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($exceptions) === 1): ?>
    <div
        data-ndb-exceptions
        data-ndb-exception-layout="focused"
        class="ndb:flex ndb:min-h-0 ndb:flex-1 ndb:flex-col ndb:overflow-hidden ndb:border-0 ndb:bg-transparent ndb:p-0"
    >
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['mode' => 'stream','frame' => 'top','dataNdbExceptionWorkspace' => true,'dataNdbExceptionFocusedWorkspace' => true,'class' => 'ndb:border-l-0 ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['mode' => 'stream','frame' => 'top','data-ndb-exception-workspace' => true,'data-ndb-exception-focused-workspace' => true,'class' => 'ndb:border-l-0 ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('body', null, ['data-ndb-exception-focused-detail' => true,'class' => 'ndb:border-0 ndb:bg-transparent ndb:p-0']); ?> 
                <?php if (isset($component)) { $__componentOriginal174cd45d5dd48f99945f19cbb85f3e63 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.exception-detail','data' => ['exception' => $exceptions[0],'index' => 0,'profileActionLabel' => $profileActionLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::exception-detail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exception' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($exceptions[0]),'index' => 0,'profile-action-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profileActionLabel)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63)): ?>
<?php $attributes = $__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63; ?>
<?php unset($__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal174cd45d5dd48f99945f19cbb85f3e63)): ?>
<?php $component = $__componentOriginal174cd45d5dd48f99945f19cbb85f3e63; ?>
<?php unset($__componentOriginal174cd45d5dd48f99945f19cbb85f3e63); ?>
<?php endif; ?>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $attributes = $__attributesOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__attributesOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $component = $__componentOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__componentOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
    </div>
<?php elseif($exceptions !== []): ?>
    <div
        data-ndb-exceptions
        data-ndb-exception-layout="split"
        x-data="{
            selectedException: 0,
            exceptionDetailOpen: false,
            selectException(index) {
                this.selectedException = index;
                this.exceptionDetailOpen = true;
                this.$nextTick(() => this.$refs.exceptionDetail?.focus());
            },
            closeException() {
                const selected = this.selectedException;
                this.exceptionDetailOpen = false;
                this.$nextTick(() => this.$root.querySelector(`[data-ndb-exception-item='${selected}']`)?.focus());
            },
        }"
        class="ndb:flex ndb:min-h-0 ndb:flex-1 ndb:flex-col ndb:overflow-hidden ndb:border-0 ndb:bg-transparent ndb:p-0"
    >
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbExceptionWorkspace' => true,'class' => 'ndb:border-l-0 ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-exception-workspace' => true,'class' => 'ndb:border-l-0 ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'exceptionDetailOpen','listRef' => 'exceptionList','dataNdbExceptionListPanel' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'exceptionDetailOpen','list-ref' => 'exceptionList','data-ndb-exception-list-panel' => true,'class' => 'ndb:border-l-0 ndb:bg-transparent ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('leading', null, []); ?> 
                            <p class="ndb:text-xs ndb:font-semibold ndb:text-zinc-600 ndb:dark:text-zinc-300">
                                <?php echo e(number_format(count($exceptions))); ?> <?php echo e(\Illuminate\Support\Str::plural('exception', count($exceptions))); ?>

                            </p>
                         <?php $__env->endSlot(); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal400c09e10729bbe23c93989a11b2d5ea)): ?>
<?php $attributes = $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea; ?>
<?php unset($__attributesOriginal400c09e10729bbe23c93989a11b2d5ea); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal400c09e10729bbe23c93989a11b2d5ea)): ?>
<?php $component = $__componentOriginal400c09e10729bbe23c93989a11b2d5ea; ?>
<?php unset($__componentOriginal400c09e10729bbe23c93989a11b2d5ea); ?>
<?php endif; ?>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('list', null, ['data-ndb-exception-list' => true]); ?> 
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $exceptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $exception): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal12e87ae2e70f588a46751718a489677b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12e87ae2e70f588a46751718a489677b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.exception-list-item','data' => ['exception' => $exception,'index' => $index]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::exception-list-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exception' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($exception),'index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($index)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal12e87ae2e70f588a46751718a489677b)): ?>
<?php $attributes = $__attributesOriginal12e87ae2e70f588a46751718a489677b; ?>
<?php unset($__attributesOriginal12e87ae2e70f588a46751718a489677b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal12e87ae2e70f588a46751718a489677b)): ?>
<?php $component = $__componentOriginal12e87ae2e70f588a46751718a489677b; ?>
<?php unset($__componentOriginal12e87ae2e70f588a46751718a489677b); ?>
<?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e)): ?>
<?php $attributes = $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e; ?>
<?php unset($__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4c4be6d116bb83bcac21444b0b3da76e)): ?>
<?php $component = $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e; ?>
<?php unset($__componentOriginal4c4be6d116bb83bcac21444b0b3da76e); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'exceptionDetailOpen','detailRef' => 'exceptionDetail','detailLabel' => 'Selected exception details','backLabel' => 'Exceptions','closeAction' => 'closeException()','dataNdbExceptionSplitDetail' => true,'class' => 'ndb:bg-transparent ndb:p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'exceptionDetailOpen','detail-ref' => 'exceptionDetail','detail-label' => 'Selected exception details','back-label' => 'Exceptions','close-action' => 'closeException()','data-ndb-exception-split-detail' => true,'class' => 'ndb:bg-transparent ndb:p-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('back', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbExceptionDetailBack' => true,'@click' => 'closeException()','label' => 'Exceptions','class' => 'ndb:bg-transparent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-exception-detail-back' => true,'@click' => 'closeException()','label' => 'Exceptions','class' => 'ndb:bg-transparent']); ?>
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
                 <?php $__env->endSlot(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $exceptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $exception): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <template x-if="selectedException === <?php echo e($index); ?>">
                        <?php if (isset($component)) { $__componentOriginal174cd45d5dd48f99945f19cbb85f3e63 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.exception-detail','data' => ['exception' => $exception,'index' => $index,'profileActionLabel' => $profileActionLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::exception-detail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['exception' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($exception),'index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($index),'profile-action-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profileActionLabel)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63)): ?>
<?php $attributes = $__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63; ?>
<?php unset($__attributesOriginal174cd45d5dd48f99945f19cbb85f3e63); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal174cd45d5dd48f99945f19cbb85f3e63)): ?>
<?php $component = $__componentOriginal174cd45d5dd48f99945f19cbb85f3e63; ?>
<?php unset($__componentOriginal174cd45d5dd48f99945f19cbb85f3e63); ?>
<?php endif; ?>
                    </template>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc)): ?>
<?php $attributes = $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc; ?>
<?php unset($__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc)): ?>
<?php $component = $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc; ?>
<?php unset($__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc); ?>
<?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $attributes = $__attributesOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__attributesOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale995b38613fb96c809a578bd6802fa71)): ?>
<?php $component = $__componentOriginale995b38613fb96c809a578bd6802fa71; ?>
<?php unset($__componentOriginale995b38613fb96c809a578bd6802fa71); ?>
<?php endif; ?>
    </div>
<?php else: ?>
    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No exceptions were reported.','success' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No exceptions were reported.','success' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $attributes = $__attributesOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__attributesOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal59bdce8317e96d0061d93be021ef628a)): ?>
<?php $component = $__componentOriginal59bdce8317e96d0061d93be021ef628a; ?>
<?php unset($__componentOriginal59bdce8317e96d0061d93be021ef628a); ?>
<?php endif; ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\exceptions.blade.php ENDPATH**/ ?>