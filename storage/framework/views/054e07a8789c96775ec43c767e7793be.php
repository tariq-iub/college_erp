
<?php ($requestPayload = $inspector['payload']); ?>
<?php ($isHttpRequest = ($profile['profile_type'] ?? 'http') === 'http'); ?>
<?php ($requestStatus = (int) ($requestPayload['status'] ?? 0)); ?>
<?php ($requestSucceeded = $requestStatus >= 200 && $requestStatus < 300); ?>
<?php ($requestFailed = $requestStatus >= 400); ?>
<?php ($requestStatusText = \Symfony\Component\HttpFoundation\Response::$statusTexts[$requestStatus] ?? ''); ?>
<?php ($requestResponseTone = $requestFailed ? 'error' : ($requestSucceeded ? 'success' : 'neutral')); ?>
<?php ($requestDuration = \NewDebugBar\Support\DurationFormatter::format($profile['metrics']['duration_ms'] ?? 0)); ?>
<?php ($requestHeaders = is_array($requestPayload['headers'] ?? null) ? $requestPayload['headers'] : []); ?>
<?php ($requestInput = is_array($requestPayload['input'] ?? null) ? $requestPayload['input'] : []); ?>
<?php ($requestQuery = is_array($requestPayload['query'] ?? null) ? $requestPayload['query'] : []); ?>
<?php ($requestSession = is_array($requestPayload['session'] ?? null) ? $requestPayload['session'] : []); ?>
<?php ($requestAuthentication = is_array($requestPayload['authentication'] ?? null) ? $requestPayload['authentication'] : []); ?>
<?php ($requestMiddleware = is_array($requestPayload['middleware'] ?? null) ? $requestPayload['middleware'] : []); ?>
<?php ($requestPath = ($requestPayload['path'] ?? null) ?: ($requestPayload['url'] ?? null) ?: '—'); ?>
<?php ($requestUrl = (string) ($requestPayload['url'] ?? '')); ?>
<?php ($requestUrlParts = parse_url($requestUrl) ?: []); ?>
<?php ($requestOrigin = isset($requestUrlParts['host']) ? ($requestUrlParts['scheme'] ?? 'http').'://'.$requestUrlParts['host'].(isset($requestUrlParts['port']) ? ':'.$requestUrlParts['port'] : '') : ''); ?>
<?php ($requestSize = (int) ($requestPayload['request_size_bytes'] ?? 0)); ?>
<?php ($requestAction = ($requestPayload['action'] ?? null) ?: 'Closure'); ?>
<?php ($requestActionSeparator = strrpos($requestAction, '\\')); ?>
<?php ($requestActionName = $requestActionSeparator === false ? $requestAction : substr($requestAction, $requestActionSeparator + 1)); ?>
<?php ($requestActionNamespace = $requestActionSeparator === false ? '' : substr($requestAction, 0, $requestActionSeparator)); ?>
<?php (
    $formatRequestBytes = static fn (int $bytes): string => $bytes >= 1024
        ? number_format($bytes / 1024, 2).' KB'
        : number_format($bytes).' B'
); ?>
<?php (
    $formatRequestValue = static function (mixed $value): string {
        if ($value === null) {
            return 'null';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        return (string) $value;
    }
); ?>
<?php (
    $requestDetailGroups = [
        'headers' => [
            'label' => 'Headers',
            'count' => count($requestHeaders),
            'items' => $requestHeaders,
        ],
        'input' => [
            'label' => 'Input',
            'count' => count($requestInput),
            'items' => $requestInput,
        ],
        'query' => [
            'label' => 'Query',
            'count' => count($requestQuery),
            'items' => $requestQuery,
        ],
        'session' => [
            'label' => 'Session',
            'count' => (int) ($requestSession['key_count'] ?? 0),
            'items' => [
                'started' => (bool) ($requestSession['present'] ?? false),
                'driver' => $requestSession['driver'] ?? '—',
                'keys' => $requestSession['keys'] ?? [],
                'flash keys' => $requestSession['flash_keys'] ?? [],
                'error bags' => $requestSession['error_bags'] ?? [],
            ],
        ],
    ]
); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isHttpRequest): ?>
    <div data-ndb-request-trace>
        <ol data-ndb-request-timeline class="ndb:list-none ndb:p-0 ndb:sm:px-6" aria-label="Request trace">
            <?php if (isset($component)) { $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-step','data' => ['dataNdbRequestStep' => 'received','label' => 'Received','icon' => 'received','tone' => 'received']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-step'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-request-step' => 'received','label' => 'Received','icon' => 'received','tone' => 'received']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('primary', null, []); ?> 
                    <div class="ndb:flex ndb:min-w-0 ndb:items-start ndb:gap-3">
                        <?php if (isset($component)) { $__componentOriginal557975a8617072becc87be5a77a48daa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal557975a8617072becc87be5a77a48daa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-operation-badge','data' => ['dataNdbRequestMethod' => true,'class' => 'ndb:mt-1 ndb:leading-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-operation-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-request-method' => true,'class' => 'ndb:mt-1 ndb:leading-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <?php echo e($requestPayload['method'] ?? 'HTTP'); ?>

                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $attributes = $__attributesOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__attributesOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal557975a8617072becc87be5a77a48daa)): ?>
<?php $component = $__componentOriginal557975a8617072becc87be5a77a48daa; ?>
<?php unset($__componentOriginal557975a8617072becc87be5a77a48daa); ?>
<?php endif; ?>
                        <span
                            data-ndb-request-path
                            class="ndb:min-w-0 ndb:font-semibold ndb:[overflow-wrap:anywhere]"
                        ><?php echo e($requestPath); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestUrl !== ''): ?>
                            <?php if (isset($component)) { $__componentOriginal554d63076cdc25215488ae19f820a1c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal554d63076cdc25215488ae19f820a1c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon-button','data' => ['dataNdbRequestCopy' => true,'name' => 'copy','copy' => $requestUrl,'colorOnly' => true,'ariaLabel' => 'Copy request URL','class' => 'ndb:size-7 ndb:shrink-0 ndb:rounded-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-request-copy' => true,'name' => 'copy','copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($requestUrl),'color-only' => true,'aria-label' => 'Copy request URL','class' => 'ndb:size-7 ndb:shrink-0 ndb:rounded-md']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal554d63076cdc25215488ae19f820a1c3)): ?>
<?php $attributes = $__attributesOriginal554d63076cdc25215488ae19f820a1c3; ?>
<?php unset($__attributesOriginal554d63076cdc25215488ae19f820a1c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal554d63076cdc25215488ae19f820a1c3)): ?>
<?php $component = $__componentOriginal554d63076cdc25215488ae19f820a1c3; ?>
<?php unset($__componentOriginal554d63076cdc25215488ae19f820a1c3); ?>
<?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                 <?php $__env->endSlot(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestOrigin !== ''): ?>
                    <p class="ndb:text-sm ndb:leading-5 ndb:text-zinc-500 ndb:[overflow-wrap:anywhere] ndb:dark:text-zinc-400">
                        <?php echo e($requestOrigin); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestSize > 0): ?>
                    <dl data-ndb-request-size class="ndb:mt-3 ndb:flex ndb:gap-3 ndb:text-sm ndb:leading-5">
                        <dt class="ndb:text-zinc-500 ndb:dark:text-zinc-400">Request size</dt>
                        <dd class="ndb:tabular-nums"><?php echo e($formatRequestBytes($requestSize)); ?></dd>
                    </dl>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $attributes = $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $component = $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-step','data' => ['dataNdbRequestStep' => 'matched','label' => 'Matched','icon' => 'matched','tone' => 'matched']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-step'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-request-step' => 'matched','label' => 'Matched','icon' => 'matched','tone' => 'matched']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('primary', null, []); ?> 
                    <code
                        data-ndb-request-controller
                        data-ndb-language="php"
                        class="ndb:font-medium ndb:[overflow-wrap:anywhere]"
                    ><?php echo e($requestActionName); ?></code>
                 <?php $__env->endSlot(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestActionNamespace !== ''): ?>
                    <code
                        data-ndb-language="php"
                        class="ndb:block ndb:text-sm ndb:leading-5 ndb:text-zinc-500 ndb:[overflow-wrap:anywhere] ndb:dark:text-zinc-400"
                    ><?php echo e($requestActionNamespace); ?></code>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <dl class="ndb:mt-4 ndb:grid ndb:max-w-3xl ndb:grid-cols-2 ndb:gap-x-5 ndb:gap-y-4 ndb:text-sm ndb:leading-5 ndb:lg:grid-cols-3">
                    <div class="ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Route</dt>
                        <dd class="ndb:mt-1 ndb:[overflow-wrap:anywhere]">
                            <?php echo e(($requestPayload['route'] ?? null) ?: 'Unnamed route'); ?>

                        </dd>
                    </div>
                    <div class="ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Middleware</dt>
                        <dd class="ndb:mt-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestMiddleware !== []): ?>
                                <?php if (isset($component)) { $__componentOriginalbcda003b944c4e19d4154efff44b49f1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbcda003b944c4e19d4154efff44b49f1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-middleware','data' => ['middleware' => $requestMiddleware]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-middleware'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['middleware' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($requestMiddleware)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbcda003b944c4e19d4154efff44b49f1)): ?>
<?php $attributes = $__attributesOriginalbcda003b944c4e19d4154efff44b49f1; ?>
<?php unset($__attributesOriginalbcda003b944c4e19d4154efff44b49f1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbcda003b944c4e19d4154efff44b49f1)): ?>
<?php $component = $__componentOriginalbcda003b944c4e19d4154efff44b49f1; ?>
<?php unset($__componentOriginalbcda003b944c4e19d4154efff44b49f1); ?>
<?php endif; ?>
                            <?php else: ?>
                                None
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </dd>
                    </div>
                    <div class="ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Guard</dt>
                        <dd class="ndb:mt-1 ndb:[overflow-wrap:anywhere]">
                            <?php echo e($requestAuthentication['guard'] ?? 'unknown'); ?>

                        </dd>
                    </div>
                    <div class="ndb:col-span-full ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Authentication</dt>
                        <dd class="ndb:mt-1 ndb:[overflow-wrap:anywhere]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($requestPayload['authenticated'] ?? false) && ! empty($requestAuthentication['model'])): ?>
                                <code
                                    data-ndb-language="php"
                                    class="ndb:text-sm"
                                ><?php echo e($requestAuthentication['model']); ?></code>
                            <?php else: ?>
                                <?php echo e(($requestPayload['authenticated'] ?? false) ? 'Authenticated' : 'Guest'); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </dd>
                    </div>
                </dl>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $attributes = $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $component = $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.request-step','data' => ['dataNdbRequestStep' => 'responded','label' => 'Responded','icon' => $requestResponseTone,'tone' => $requestResponseTone,'last' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::request-step'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-request-step' => 'responded','label' => 'Responded','icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($requestResponseTone),'tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($requestResponseTone),'last' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('primary', null, []); ?> 
                    <p
                        data-ndb-request-status
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'ndb:text-xl ndb:font-medium ndb:leading-7 ndb:tabular-nums ndb:[overflow-wrap:anywhere] ndb:lg:text-2xl',
                            'ndb:text-emerald-600 ndb:dark:text-emerald-400' => $requestSucceeded,
                            'ndb:text-red-600 ndb:dark:text-red-400' => $requestFailed,
                        ]); ?>"
                    >
                        <?php echo e(trim(($requestStatus ?: '—').' '.$requestStatusText)); ?>

                    </p>
                 <?php $__env->endSlot(); ?>

                <dl class="ndb:mt-2 ndb:grid ndb:max-w-3xl ndb:grid-cols-2 ndb:gap-x-5 ndb:gap-y-4 ndb:text-sm ndb:leading-5 ndb:lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)]">
                    <div class="ndb:col-span-full ndb:min-w-0 ndb:lg:col-span-1">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Content type</dt>
                        <dd class="ndb:mt-1 ndb:[overflow-wrap:anywhere]">
                            <?php echo e(($requestPayload['content_type'] ?? null) ?: '—'); ?>

                        </dd>
                    </div>
                    <div class="ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Response size</dt>
                        <dd class="ndb:mt-1 ndb:tabular-nums">
                            <?php echo e($formatRequestBytes((int) ($requestPayload['response_size_bytes'] ?? 0))); ?>

                        </dd>
                    </div>
                    <div class="ndb:min-w-0">
                        <dt class="ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Total duration</dt>
                        <dd class="ndb:mt-1 ndb:tabular-nums"><?php echo e($requestDuration); ?></dd>
                    </div>
                </dl>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $attributes = $__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__attributesOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b)): ?>
<?php $component = $__componentOriginald41c0c43b58c440bee5aa487d3b20d9b; ?>
<?php unset($__componentOriginald41c0c43b58c440bee5aa487d3b20d9b); ?>
<?php endif; ?>
        </ol>
    </div>

    <details
        data-ndb-request-details
        class="ndb:group ndb:mt-4 ndb:overflow-hidden ndb:rounded-xl ndb:border ndb:border-zinc-200/90 ndb:bg-white/45 ndb:sm:mx-6 ndb:sm:mt-8 ndb:dark:border-zinc-800 ndb:dark:bg-zinc-900/25"
    >
        <summary class="ndb:flex ndb:cursor-pointer ndb:list-none ndb:items-center ndb:gap-3 ndb:px-3 ndb:py-3 ndb:focus-visible:outline-2 ndb:focus-visible:outline-inset ndb:focus-visible:outline-indigo-500 ndb:sm:px-4">
            <span class="ndb:min-w-0 ndb:flex-1">
                <span class="ndb:block ndb:text-sm ndb:font-semibold">Request details</span>
                <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400">Headers, input, query parameters, and session</span>
            </span>
            <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'chevron-down','class' => 'ndb:size-3.5 ndb:text-zinc-400 ndb:transition ndb:group-open:rotate-180']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','class' => 'ndb:size-3.5 ndb:text-zinc-400 ndb:transition ndb:group-open:rotate-180']); ?>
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
        <div
            x-data="{ requestDetail: 'headers' }"
            class="ndb:border-t ndb:border-zinc-200/90 ndb:sm:grid ndb:sm:grid-cols-[11rem_minmax(0,1fr)] ndb:dark:border-zinc-800"
        >
            <div class="ndb:grid ndb:grid-cols-2 ndb:gap-1 ndb:border-b ndb:border-zinc-200/90 ndb:bg-zinc-50/70 ndb:p-2 ndb:sm:block ndb:sm:border-r ndb:sm:border-b-0 ndb:dark:border-zinc-800 ndb:dark:bg-zinc-900/50">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $requestDetailGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requestDetailKey => $requestDetailGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button
                        type="button"
                        data-ndb-request-detail="<?php echo e($requestDetailKey); ?>"
                        @click="requestDetail = <?php echo \Illuminate\Support\Js::from($requestDetailKey)->toHtml() ?>"
                        :aria-pressed="requestDetail === <?php echo \Illuminate\Support\Js::from($requestDetailKey)->toHtml() ?>"
                        :class="requestDetail === <?php echo \Illuminate\Support\Js::from($requestDetailKey)->toHtml() ?> ? 'ndb:bg-indigo-50 ndb:text-indigo-700 ndb:dark:bg-indigo-950/70 ndb:dark:text-indigo-300' : 'ndb:text-zinc-600 ndb:hover:bg-white ndb:hover:text-zinc-950 ndb:dark:text-zinc-400 ndb:dark:hover:bg-zinc-800 ndb:dark:hover:text-white'"
                        class="ndb:flex ndb:w-full ndb:min-w-0 ndb:items-center ndb:gap-2 ndb:rounded-lg ndb:px-3 ndb:py-2 ndb:text-left ndb:transition ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-1 ndb:focus-visible:outline-indigo-500"
                    >
                        <span class="ndb:min-w-0 ndb:flex-1 ndb:truncate ndb:text-xs ndb:font-bold"><?php echo e($requestDetailGroup['label']); ?></span>
                        <span
                            data-ndb-request-detail-count
                            class="ndb:shrink-0 ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-400"
                        ><?php echo e($requestDetailGroup['count']); ?></span>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="ndb:min-w-0 ndb:p-3 ndb:sm:p-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $requestDetailGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requestDetailKey => $requestDetailGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div
                        data-ndb-request-detail-panel="<?php echo e($requestDetailKey); ?>"
                        x-show.important="requestDetail === <?php echo \Illuminate\Support\Js::from($requestDetailKey)->toHtml() ?>"
                    >
                        <div class="ndb:flex ndb:items-center ndb:justify-between ndb:gap-3">
                            <div class="ndb:flex ndb:min-w-0 ndb:items-baseline ndb:gap-3">
                                <h3 class="ndb:text-xs ndb:font-bold"><?php echo e($requestDetailGroup['label']); ?></h3>
                                <span
                                    data-ndb-request-detail-panel-count
                                    class="ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-400"
                                ><?php echo e($requestDetailGroup['count']); ?></span>
                            </div>
                            <?php if (isset($component)) { $__componentOriginalfc6affa6a36aad399f5e455ba57d8a06 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.copy-button','data' => ['copy' => json_encode($requestDetailGroup['items'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),'class' => 'ndb:shrink-0 ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-indigo-300']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::copy-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['copy' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(json_encode($requestDetailGroup['items'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)),'class' => 'ndb:shrink-0 ndb:text-xs ndb:font-bold ndb:text-indigo-600 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500 ndb:dark:text-indigo-300']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                Copy all
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06)): ?>
<?php $attributes = $__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06; ?>
<?php unset($__attributesOriginalfc6affa6a36aad399f5e455ba57d8a06); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc6affa6a36aad399f5e455ba57d8a06)): ?>
<?php $component = $__componentOriginalfc6affa6a36aad399f5e455ba57d8a06; ?>
<?php unset($__componentOriginalfc6affa6a36aad399f5e455ba57d8a06); ?>
<?php endif; ?>
                        </div>

                        <div class="ndb:mt-3 ndb:overflow-x-auto">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requestDetailGroup['items'] !== []): ?>
                                <table class="ndb:w-full ndb:table-fixed ndb:border-collapse ndb:text-left">
                                    <thead>
                                        <tr class="ndb:border-b ndb:border-zinc-200/90 ndb:dark:border-zinc-800">
                                            <th
                                                scope="col"
                                                class="ndb:w-2/5 ndb:pb-2 ndb:pr-4 ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400"
                                            >
                                                Name
                                            </th>
                                            <th
                                                scope="col"
                                                class="ndb:pb-2 ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400"
                                            >
                                                Value
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $requestDetailGroup['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requestDetailName => $requestDetailValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <tr class="ndb:border-b ndb:border-zinc-200/70 ndb:last:border-b-0 ndb:dark:border-zinc-800/80">
                                                <th
                                                    scope="row"
                                                    class="ndb:py-2 ndb:pr-4 ndb:align-top ndb:text-xs ndb:font-medium ndb:text-zinc-600 ndb:dark:text-zinc-300"
                                                >
                                                    <?php echo e($requestDetailName); ?>

                                                </th>
                                                <td class="ndb:break-words ndb:py-2 ndb:align-top ndb:text-xs ndb:text-zinc-800 ndb:dark:text-zinc-200">
                                                    <?php echo e($formatRequestValue($requestDetailValue)); ?>

                                                </td>
                                            </tr>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p class="ndb:rounded-lg ndb:bg-zinc-50 ndb:px-3 ndb:py-3 ndb:text-xs ndb:text-zinc-500 ndb:sm:py-4 ndb:dark:bg-zinc-900 ndb:dark:text-zinc-400">
                                    No <?php echo e(strtolower($requestDetailGroup['label'])); ?> were captured.
                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </details>
<?php else: ?>
    <div class="ndb:rounded-xl ndb:border ndb:border-zinc-200 ndb:p-3 ndb:sm:p-4 ndb:dark:border-zinc-800">
        <h3 class="ndb:text-xs ndb:font-bold">Runtime summary</h3>
        <dl class="ndb:mt-3 ndb:grid ndb:grid-cols-2 ndb:gap-x-3 ndb:gap-y-2 ndb:sm:mt-4 ndb:sm:grid-cols-4 ndb:sm:gap-x-5 ndb:sm:gap-y-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                ['Type', str($profile['profile_type'] ?? 'runtime')->replace('_', ' ')->title()],
                ['Name', ($requestPayload['name'] ?? null) ?: $requestPath],
                ['Status', $requestPayload['exit_code'] ?? $requestPayload['status'] ?? '—'],
                ['Duration', $requestDuration],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="ndb:min-w-0">
                    <dt class="ndb:text-xs ndb:font-semibold ndb:uppercase ndb:tracking-wider ndb:text-zinc-400">
                        <?php echo e($label); ?>

                    </dt>
                    <dd class="ndb:mt-1 ndb:truncate ndb:text-xs ndb:font-semibold"><?php echo e($value); ?></dd>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </dl>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\request.blade.php ENDPATH**/ ?>