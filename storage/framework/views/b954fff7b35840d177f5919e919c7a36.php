
<?php
    $rawAuthorizationItems = array_values(array_filter(
        $inspector['payload']['items'] ?? [],
        static fn (mixed $item): bool => is_array($item),
    ));
    $shortType = static fn (string $type): string => class_basename($type);
    $authorizationItems = collect($rawAuthorizationItems)
        ->map(function (array $item, int $index) use ($shortType): array {
            $ability = is_string($item['ability'] ?? null) && $item['ability'] !== ''
                ? $item['ability']
                : 'Ability unavailable';
            $result = ($item['result'] ?? null) === 'allowed' ? 'allowed' : 'denied';
            $rawUser = is_array($item['user'] ?? null) ? $item['user'] : [];
            $userType = is_string($rawUser['type'] ?? null) && $rawUser['type'] !== ''
                ? $rawUser['type']
                : null;
            $userName = is_string($rawUser['name'] ?? null) && $rawUser['name'] !== ''
                ? $rawUser['name']
                : null;
            $userIdentifierName = is_string($rawUser['identifier_name'] ?? null) && $rawUser['identifier_name'] !== ''
                ? $rawUser['identifier_name']
                : null;
            $userIdentifier = is_scalar($rawUser['identifier'] ?? null) ? $rawUser['identifier'] : null;
            $userLabel = match (true) {
                $userType === null => 'Guest',
                $userName !== null => $userName,
                $userIdentifier !== null => $shortType($userType).' '.(string) $userIdentifier,
                default => $shortType($userType),
            };
            $legacyHandler = is_string($item['handler'] ?? null) && $item['handler'] !== ''
                ? $item['handler']
                : 'callback';
            $handlerKind = in_array($item['handler_kind'] ?? null, ['policy', 'callback'], true)
                ? $item['handler_kind']
                : ($legacyHandler === 'callback' ? 'callback' : 'policy');
            $handlerName = is_string($item['handler_name'] ?? null) && $item['handler_name'] !== ''
                ? $item['handler_name']
                : ($legacyHandler === 'callback' ? 'Gate callback' : $legacyHandler);
            $handlerSource = is_array($item['handler_source'] ?? null) ? $item['handler_source'] : null;
            $handlerSourceLabel = $handlerSource === null
                ? null
                : ($handlerSource['file'] ?? 'Unknown source').':'.($handlerSource['line'] ?? '?');
            $handlerAvailable = $handlerKind === 'policy'
                || $handlerSource !== null
                || $handlerName !== 'Gate callback';
            $handlerLabel = match (true) {
                ! $handlerAvailable => 'Authorization logic',
                $handlerKind === 'policy' => 'Matched policy method',
                default => 'Matched Gate callback',
            };
            $rawArguments = array_values(array_filter(
                is_array($item['arguments'] ?? null) ? $item['arguments'] : [],
                static fn (mixed $argument): bool => is_array($argument),
            ));

            if ($rawArguments === [] && ! array_key_exists('arguments', $item)) {
                $legacyTypes = array_values(array_filter(
                    $item['argument_types'] ?? [],
                    static fn (mixed $type): bool => is_string($type) && $type !== '',
                ));
                $rawArguments = array_values(array_map(
                    static fn (string $type, int $argumentIndex): array => [
                        'position' => $argumentIndex + 1,
                        'kind' => 'object',
                        'type' => $type,
                    ],
                    $legacyTypes,
                    array_keys($legacyTypes),
                ));
            }

            $arguments = collect($rawArguments)
                ->map(function (array $argument, int $argumentIndex) use ($handlerKind, $shortType): array {
                    $position = max(1, (int) ($argument['position'] ?? ($argumentIndex + 1)));
                    $type = is_string($argument['type'] ?? null) && $argument['type'] !== ''
                        ? $argument['type']
                        : 'unknown';
                    $kind = is_string($argument['kind'] ?? null) ? $argument['kind'] : 'value';
                    $name = is_string($argument['name'] ?? null) && $argument['name'] !== ''
                        ? $argument['name']
                        : null;
                    $identifier = is_scalar($argument['identifier'] ?? null) ? $argument['identifier'] : null;
                    $routeKeyName = is_string($argument['route_key_name'] ?? null) && $argument['route_key_name'] !== ''
                        ? $argument['route_key_name']
                        : null;
                    $routeKey = is_scalar($argument['route_key'] ?? null) ? $argument['route_key'] : null;
                    $hasValue = array_key_exists('value', $argument);
                    $value = $argument['value'] ?? null;
                    $valueLabel = match (true) {
                        is_bool($value) => $value ? 'true' : 'false',
                        $value === null => 'null',
                        is_scalar($value) => (string) $value,
                        default => json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: 'Unavailable',
                    };
                    $label = match (true) {
                        $name !== null => $name,
                        $routeKey !== null => $shortType($type).' '.(string) $routeKey,
                        $identifier !== null => $shortType($type).' '.(string) $identifier,
                        $hasValue => $valueLabel,
                        default => $shortType($type),
                    };
                    $identityLabel = match (true) {
                        $routeKey !== null && $routeKeyName !== null => $routeKeyName.' '.(string) $routeKey,
                        $identifier !== null => 'Identifier '.(string) $identifier,
                        $hasValue => 'Value '.$valueLabel,
                        default => null,
                    };

                    return [
                        'position' => $position,
                        'role_label' => match (true) {
                            $handlerKind === 'policy' && $position === 1 => 'Resource',
                            $handlerKind === 'policy' => 'Additional context '.($position - 1),
                            default => 'Argument '.$position,
                        },
                        'kind' => $kind,
                        'type' => $type,
                        'label' => $label,
                        'identity_label' => $identityLabel,
                    ];
                })
                ->values()
                ->all();
            $argumentCount = count($arguments);
            $argumentSummary = match (true) {
                $argumentCount === 0 => '—',
                $argumentCount === 1 => $arguments[0]['label'],
                default => $arguments[0]['label'].' and '.($argumentCount - 1).' more',
            };
            $callsite = is_array($item['callsite'] ?? null) ? $item['callsite'] : null;
            $callsiteLabel = $callsite === null
                ? null
                : ($callsite['copy'] ?? (($callsite['file'] ?? 'Unknown source').':'.($callsite['line'] ?? '?')));
            $resultMessage = is_string($item['result_message'] ?? null) && $item['result_message'] !== ''
                ? $item['result_message']
                : null;
            $resultCode = is_scalar($item['result_code'] ?? null) ? (string) $item['result_code'] : null;
            $resultStatus = is_numeric($item['result_status'] ?? null) ? (int) $item['result_status'] : null;
            $stack = array_values(array_filter(
                is_array($item['stack'] ?? null) ? $item['stack'] : [],
                static fn (mixed $frame): bool => is_array($frame) && is_string($frame['file'] ?? null),
            ));
            $firstFrame = $stack[0] ?? null;
            $callsiteDuplicatesStack = $callsite !== null
                && is_array($firstFrame)
                && ($callsite['file'] ?? null) === ($firstFrame['file'] ?? null)
                && ($callsite['line'] ?? null) === ($firstFrame['line'] ?? null);
            $copyEvidenceData = [
                'result' => $result,
                'ability' => $ability,
                'user' => $item['user'] ?? null,
                'arguments' => $item['arguments'] ?? $item['argument_types'] ?? [],
                'authorization_logic' => [
                    'kind' => $handlerKind,
                    'name' => $handlerName,
                    'source' => $handlerSource,
                ],
                'authorization_response' => [
                    'message' => $resultMessage,
                    'code' => $resultCode,
                    'status' => $resultStatus,
                ],
                'stack' => $stack,
            ];

            if ($callsite !== null && ! $callsiteDuplicatesStack) {
                $copyEvidenceData['checked_from'] = $callsite;
            }

            $copyEvidence = json_encode(
                $copyEvidenceData,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
            ) ?: '{}';

            return [
                'execution' => (int) ($item['execution'] ?? ($index + 1)),
                'ability' => $ability,
                'result' => $result,
                'result_label' => ucfirst($result),
                'result_message' => $resultMessage,
                'result_code' => $resultCode,
                'result_status' => $resultStatus,
                'user_label' => $userLabel,
                'user_type' => $userType,
                'user_identifier_name' => $userIdentifierName,
                'user_identifier' => $userIdentifier,
                'arguments' => $arguments,
                'argument_summary' => $argumentSummary,
                'handler_kind' => $handlerKind,
                'handler_label' => $handlerLabel,
                'handler_available' => $handlerAvailable,
                'handler_name' => $handlerName,
                'handler_source_label' => $handlerSourceLabel,
                'callsite_label' => $callsiteLabel,
                'stack' => $stack,
                'copy_evidence' => $copyEvidence,
                'search' => mb_strtolower(implode(' ', array_filter([
                    $ability,
                    $result,
                    $userLabel,
                    $userType,
                    $argumentSummary,
                    $handlerName,
                    $handlerSourceLabel,
                    $callsiteLabel,
                    $resultMessage,
                    $resultCode,
                ], static fn (mixed $value): bool => is_scalar($value)))),
            ];
        })
        ->values()
        ->all();
    $authorizationCounts = array_count_values(array_column($authorizationItems, 'result'));
    $authorizationFilters = [
        'all' => ['All', count($authorizationItems)],
        'denied' => ['Denied', $authorizationCounts['denied'] ?? 0],
        'allowed' => ['Allowed', $authorizationCounts['allowed'] ?? 0],
    ];
?>

<div
    data-ndb-authorization
    x-init="refresh()"
    class="ndb:space-y-4 ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col ndb:lg:space-y-0"
>
    <script type="application/json" data-ndb-authorization-payload>
        <?php echo e(base64_encode(\Illuminate\Support\Js::encode($authorizationItems))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($authorizationItems !== []): ?>
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbAuthorizationWorkspace' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-authorization-workspace' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'authorizationDetailOpen','listRef' => 'authorizationList']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'authorizationDetailOpen','list-ref' => 'authorizationList']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => count($authorizationItems) > 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(count($authorizationItems) > 5)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('leading', null, []); ?> 
                            <p
                                data-ndb-authorization-summary
                                class="ndb:min-w-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-600 ndb:dark:text-zinc-300"
                            >
                                <span data-ndb-authorization-summary-count class="ndb:block">
                                    <?php echo e(number_format(count($authorizationItems))); ?> <?php echo e(\Illuminate\Support\Str::plural('decision', count($authorizationItems))); ?>

                                </span>
                                <span
                                    x-show.important="visibleAuthorizationCount !== authorizationDecisions.length"
                                    class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:font-medium ndb:text-zinc-400"
                                >
                                    <span x-text="visibleAuthorizationCount"></span> shown
                                </span>
                            </p>
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('search', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search authorization decisions','placeholder' => 'Search ability, user, or arguments','dataNdbAuthorizationSearch' => true,'xModel' => 'authorizationSearch','@input.debounce.100ms' => 'applyAuthorizationView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search authorization decisions','placeholder' => 'Search ability, user, or arguments','data-ndb-authorization-search' => true,'x-model' => 'authorizationSearch','@input.debounce.100ms' => 'applyAuthorizationView()']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8adfb31dbf4f25216bf161856a075c2)): ?>
<?php $attributes = $__attributesOriginala8adfb31dbf4f25216bf161856a075c2; ?>
<?php unset($__attributesOriginala8adfb31dbf4f25216bf161856a075c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8adfb31dbf4f25216bf161856a075c2)): ?>
<?php $component = $__componentOriginala8adfb31dbf4f25216bf161856a075c2; ?>
<?php unset($__componentOriginala8adfb31dbf4f25216bf161856a075c2); ?>
<?php endif; ?>
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('filter', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter authorization decisions','dataNdbAuthorizationFilterControl' => true,'xModel' => 'authorizationFilter','@change' => 'setAuthorizationFilter($event.target.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter authorization decisions','data-ndb-authorization-filter-control' => true,'x-model' => 'authorizationFilter','@change' => 'setAuthorizationFilter($event.target.value)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $authorizationFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter => [$label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($filter); ?>" data-ndb-authorization-filter="<?php echo e($filter); ?>">
                                        <?php echo e($label); ?> (<?php echo e($count); ?>)
                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2)): ?>
<?php $attributes = $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2; ?>
<?php unset($__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2)): ?>
<?php $component = $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2; ?>
<?php unset($__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2); ?>
<?php endif; ?>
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

                 <?php $__env->slot('list', null, ['data-ndb-authorization-list' => true]); ?> 
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $authorizationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decision): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            data-ndb-authorization-item="<?php echo e($decision['execution']); ?>"
                            data-ndb-authorization-execution="<?php echo e($decision['execution']); ?>"
                            data-ndb-authorization-result="<?php echo e($decision['result']); ?>"
                            data-ndb-authorization-search-value="<?php echo e($decision['search']); ?>"
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'authorization-'.e($decision['execution']).''; ?>wire:key="authorization-<?php echo e($decision['execution']); ?>"
                            @click="selectAuthorizationDecision(<?php echo e($decision['execution']); ?>)"
                            :aria-pressed="authorizationSelected === <?php echo e($decision['execution']); ?>"
                            :class="authorizationSelected === <?php echo e($decision['execution']); ?>

                                ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
                                : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
                            class="ndb:grid ndb:h-auto ndb:w-full ndb:grid-cols-[minmax(0,1fr)_4.75rem] ndb:items-start ndb:gap-x-3 ndb:gap-y-1.5 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:sm:py-3"
                        >
                            <span class="ndb:col-span-2 ndb:flex ndb:min-w-0 ndb:items-baseline ndb:gap-2">
                                <span
                                    data-ndb-authorization-ability
                                    class="ndb:min-w-0 ndb:break-words ndb:text-xs ndb:font-bold ndb:leading-5"
                                ><?php echo e($decision['ability']); ?></span>
                                <span
                                    data-ndb-authorization-result-label
                                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'ndb:shrink-0 ndb:bg-transparent ndb:text-xs ndb:font-bold',
                                        'ndb:text-emerald-700 ndb:dark:text-emerald-300' => $decision['result'] === 'allowed',
                                        'ndb:text-red-700 ndb:dark:text-red-300' => $decision['result'] === 'denied',
                                    ]); ?>"
                                ><?php echo e($decision['result_label']); ?></span>
                            </span>
                            <span class="ndb:col-span-2 ndb:grid ndb:min-w-0 ndb:grid-cols-[4.75rem_minmax(0,1fr)] ndb:gap-x-2 ndb:gap-y-1 ndb:text-xs ndb:leading-4">
                                <span class="ndb:font-semibold ndb:text-zinc-400">User</span>
                                <span data-ndb-authorization-user class="ndb:min-w-0 ndb:bg-transparent ndb:p-0">
                                    <span class="ndb:block ndb:min-w-0 ndb:truncate ndb:font-semibold ndb:text-zinc-600 ndb:dark:text-zinc-300"><?php echo e($decision['user_label']); ?></span>
                                </span>
                                <span class="ndb:font-semibold ndb:text-zinc-400">Arguments</span>
                                <span data-ndb-authorization-arguments class="ndb:min-w-0 ndb:bg-transparent ndb:p-0">
                                    <span class="ndb:block ndb:min-w-0 ndb:truncate ndb:text-zinc-500 ndb:dark:text-zinc-400"><?php echo e($decision['argument_summary']); ?></span>
                                </span>
                            </span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('empty', null, ['x-show.important' => 'visibleAuthorizationCount === 0']); ?> 
                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No authorization decisions match these filters.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No authorization decisions match these filters.']); ?>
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

            <?php if (isset($component)) { $__componentOriginald2cfd144a15acff267ba3dde9805eb97 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2cfd144a15acff267ba3dde9805eb97 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.authorization-detail','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::authorization-detail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald2cfd144a15acff267ba3dde9805eb97)): ?>
<?php $attributes = $__attributesOriginald2cfd144a15acff267ba3dde9805eb97; ?>
<?php unset($__attributesOriginald2cfd144a15acff267ba3dde9805eb97); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald2cfd144a15acff267ba3dde9805eb97)): ?>
<?php $component = $__componentOriginald2cfd144a15acff267ba3dde9805eb97; ?>
<?php unset($__componentOriginald2cfd144a15acff267ba3dde9805eb97); ?>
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
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No authorization decisions were captured.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No authorization decisions were captured.']); ?>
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
</div>
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\authorization.blade.php ENDPATH**/ ?>