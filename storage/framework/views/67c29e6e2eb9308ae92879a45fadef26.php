<details
    data-ndb-mail-actions
    x-show="selectedMailMessage.has_html || selectedMailMessage.has_text || selectedMailMessage.related_profile_id"
    x-data="{ mailActionsOpen: false }"
    @toggle="mailActionsOpen = $el.open"
    @click.outside="$el.open = false"
    @keydown.escape.stop.prevent="
        $el.open = false;
        $refs.mailActionsTrigger.focus();
    "
    class="ndb:relative ndb:m-0 ndb:shrink-0 ndb:border-0 ndb:bg-transparent ndb:p-0"
>
    <summary
        x-ref="mailActionsTrigger"
        data-ndb-mail-actions-trigger
        :aria-expanded="mailActionsOpen"
        aria-controls="newdebugbar-mail-actions-menu"
        aria-haspopup="menu"
        aria-label="Mail actions"
        title="Mail actions"
        :class="mailActionsOpen
            ? 'ndb:border-indigo-300 ndb:bg-indigo-50 ndb:text-indigo-700 ndb:dark:border-indigo-700 ndb:dark:bg-indigo-950/50 ndb:dark:text-indigo-300'
            : 'ndb:border-zinc-200 ndb:bg-white/75 ndb:text-zinc-600 ndb:hover:bg-zinc-100 ndb:hover:text-zinc-950 ndb:dark:border-zinc-700 ndb:dark:bg-zinc-900/75 ndb:dark:text-zinc-300 ndb:dark:hover:bg-zinc-800 ndb:dark:hover:text-white'"
        class="ndb:flex ndb:size-8 ndb:cursor-pointer ndb:list-none ndb:items-center ndb:justify-center ndb:rounded-lg ndb:border ndb:transition-colors ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500"
    >
        <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'ellipsis','size' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'ellipsis','size' => '4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
    </summary>

    <?php if (isset($component)) { $__componentOriginal72ced61348f4681cb010adcbbba38b66 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ced61348f4681cb010adcbbba38b66 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.popover-surface','data' => ['id' => 'newdebugbar-mail-actions-menu','direction' => 'below','widthClass' => 'ndb:w-64','arrowClass' => 'ndb:right-[8px]','dataNdbMailActionsMenu' => true,'role' => 'menu','ariaLabel' => 'Mail actions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::popover-surface'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'newdebugbar-mail-actions-menu','direction' => 'below','width-class' => 'ndb:w-64','arrow-class' => 'ndb:right-[8px]','data-ndb-mail-actions-menu' => true,'role' => 'menu','aria-label' => 'Mail actions']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <button
            data-ndb-mail-open-related
            x-show.important="selectedMailMessage.related_profile_id"
            @click="
                $el.closest('details').open = false;
                inspector.openRelatedProfile(
                    selectedMailMessage.related_profile_id,
                    selectedMailMessage.related_inspector,
                );
            "
            type="button"
            role="menuitem"
            class="ndb:flex ndb:h-auto ndb:min-h-11 ndb:w-full ndb:items-center ndb:gap-3 ndb:rounded-lg ndb:bg-transparent ndb:px-3 ndb:py-2 ndb:text-left ndb:text-zinc-700 ndb:transition-colors ndb:hover:bg-zinc-100 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-200 ndb:dark:hover:bg-white/10"
        >
            <span class="ndb:flex ndb:size-8 ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-lg ndb:bg-indigo-50 ndb:text-indigo-600 ndb:dark:bg-indigo-950/60 ndb:dark:text-indigo-300">
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'external-link','size' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external-link','size' => '4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
            </span>
            <span class="ndb:min-w-0">
                <span class="ndb:block ndb:text-xs ndb:font-bold" x-text="selectedMailMessage.related_label"></span>
                <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-zinc-400">Follow the linked queue activity</span>
            </span>
        </button>
        <a
            data-ndb-mail-open-preview
            :href="mailPreviewUrl()"
            x-show.important="selectedMailMessage.has_html || selectedMailMessage.has_text"
            @click="$el.closest('details').open = false"
            target="_blank"
            rel="noopener noreferrer"
            role="menuitem"
            class="ndb:flex ndb:h-auto ndb:min-h-11 ndb:w-full ndb:items-center ndb:gap-3 ndb:rounded-lg ndb:bg-transparent ndb:px-3 ndb:py-2 ndb:text-left ndb:text-zinc-700 ndb:no-underline ndb:transition-colors ndb:hover:bg-zinc-100 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-200 ndb:dark:hover:bg-white/10"
        >
            <span class="ndb:flex ndb:size-8 ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-lg ndb:bg-indigo-50 ndb:text-indigo-600 ndb:dark:bg-indigo-950/60 ndb:dark:text-indigo-300">
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'external-link','size' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external-link','size' => '4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
            </span>
            <span class="ndb:min-w-0">
                <span class="ndb:block ndb:text-xs ndb:font-bold">Open preview</span>
                <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-zinc-400">Open the rendered message in a new tab</span>
            </span>
        </a>
        <a
            data-ndb-mail-download
            :href="selectedMailMessage.eml_url"
            x-show.important="selectedMailMessage.eml_url"
            @click="$el.closest('details').open = false"
            role="menuitem"
            class="ndb:flex ndb:h-auto ndb:min-h-11 ndb:w-full ndb:items-center ndb:gap-3 ndb:rounded-lg ndb:bg-transparent ndb:px-3 ndb:py-2 ndb:text-left ndb:text-zinc-700 ndb:no-underline ndb:transition-colors ndb:hover:bg-zinc-100 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-zinc-200 ndb:dark:hover:bg-white/10"
        >
            <span class="ndb:flex ndb:size-8 ndb:shrink-0 ndb:items-center ndb:justify-center ndb:rounded-lg ndb:bg-emerald-50 ndb:text-emerald-600 ndb:dark:bg-emerald-950/60 ndb:dark:text-emerald-300">
                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'download','size' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','size' => '4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $attributes = $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb)): ?>
<?php $component = $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb; ?>
<?php unset($__componentOriginal0d87133d9361c0f21fbbf537c41e95bb); ?>
<?php endif; ?>
            </span>
            <span class="ndb:min-w-0">
                <span class="ndb:block ndb:text-xs ndb:font-bold">Download .EML</span>
                <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-zinc-400">Save the raw captured message</span>
            </span>
        </a>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal72ced61348f4681cb010adcbbba38b66)): ?>
<?php $attributes = $__attributesOriginal72ced61348f4681cb010adcbbba38b66; ?>
<?php unset($__attributesOriginal72ced61348f4681cb010adcbbba38b66); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal72ced61348f4681cb010adcbbba38b66)): ?>
<?php $component = $__componentOriginal72ced61348f4681cb010adcbbba38b66; ?>
<?php unset($__componentOriginal72ced61348f4681cb010adcbbba38b66); ?>
<?php endif; ?>
</details>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\components\mail-actions.blade.php ENDPATH**/ ?>