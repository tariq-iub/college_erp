
<?php
    $hasEvidence = static function (mixed $value): bool {
        if ($value === null || $value === '') {
            return false;
        }

        return ! is_array($value) || $value !== [];
    };
    $httpItems = collect($inspector['payload']['items'] ?? [])
        ->map(function (array $item) use ($hasEvidence): array {
            $callsite = is_array($item['callsite'] ?? null) ? $item['callsite'] : null;
            $callsiteFile = trim((string) ($callsite['file'] ?? ''));
            $callsiteLine = is_numeric($callsite['line'] ?? null) ? (int) $callsite['line'] : null;
            $request = is_array($item['request'] ?? null) ? $item['request'] : [];
            $response = is_array($item['response'] ?? null) ? $item['response'] : [];
            $item['stack'] = array_values(is_array($item['stack'] ?? null) ? $item['stack'] : []);

            $item['callsite_label'] = $callsiteFile === ''
                ? null
                : $callsiteFile.($callsiteLine === null ? '' : ':'.$callsiteLine);
            $item['has_source'] = $item['callsite_label'] !== null || $item['stack'] !== [];
            $item['request_has_headers'] = $hasEvidence($request['headers'] ?? null);
            $item['request_has_body'] = $hasEvidence($request['body'] ?? null);
            $item['response_has_headers'] = $hasEvidence($response['headers'] ?? null);
            $item['response_has_body'] = $hasEvidence($response['body'] ?? null);

            return $item;
        })
        ->values()
        ->all();
    $httpSummary = $inspector['summary'] ?? [];
?>

<div data-ndb-http-client x-init="refresh()" class="ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col">
    <script type="application/json" data-ndb-http-client-payload>
        <?php echo e(base64_encode(json_encode($httpItems, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($httpItems !== []): ?>
        <?php if (isset($component)) { $__componentOriginalbc959aa34e14282c4a710c72ffcfa181 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbc959aa34e14282c4a710c72ffcfa181 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.http-client-workspace','data' => ['items' => $httpItems,'summary' => $httpSummary]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::http-client-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($httpItems),'summary' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($httpSummary)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbc959aa34e14282c4a710c72ffcfa181)): ?>
<?php $attributes = $__attributesOriginalbc959aa34e14282c4a710c72ffcfa181; ?>
<?php unset($__attributesOriginalbc959aa34e14282c4a710c72ffcfa181); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbc959aa34e14282c4a710c72ffcfa181)): ?>
<?php $component = $__componentOriginalbc959aa34e14282c4a710c72ffcfa181; ?>
<?php unset($__componentOriginalbc959aa34e14282c4a710c72ffcfa181); ?>
<?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['centered' => true,'dataNdbHttpClientEmpty' => true,'label' => 'No outbound HTTP requests were captured for this request.','description' => 'Requests made through Laravel\'s HTTP client will appear here with their response, timing, and source.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['centered' => true,'data-ndb-http-client-empty' => true,'label' => 'No outbound HTTP requests were captured for this request.','description' => 'Requests made through Laravel\'s HTTP client will appear here with their response, timing, and source.']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\http_client.blade.php ENDPATH**/ ?>