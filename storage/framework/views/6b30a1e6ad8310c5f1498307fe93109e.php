
<?php
    $capturedMailItems = $inspector['payload']['items'] ?? [];
    $mailSummary = $inspector['summary'];
    $formatMailBytes = static fn (int $bytes): string => match (true) {
        $bytes >= 1024 * 1024 => number_format($bytes / (1024 * 1024), 2).' MB',
        $bytes >= 1024 => number_format($bytes / 1024, 2).' KB',
        default => number_format($bytes).' B',
    };
    $mailItems = collect($capturedMailItems)
        ->values()
        ->map(function (array $item, int $index) use ($formatMailBytes, $profileId): array {
            $preview = is_array($item['preview'] ?? null) ? $item['preview'] : [];
            $attachments = collect(is_array($preview['attachments'] ?? null) ? $preview['attachments'] : [])
                ->values()
                ->map(function (mixed $attachment, int $attachmentIndex) use ($formatMailBytes, $index, $profileId): array {
                    $attachment = is_array($attachment) ? $attachment : [];
                    $sizeBytes = is_numeric($attachment['size_bytes'] ?? null)
                        ? max(0, (int) $attachment['size_bytes'])
                        : null;
                    $downloadable = is_string($attachment['body_base64'] ?? null);

                    return [
                        'name' => is_string($attachment['name'] ?? null) && $attachment['name'] !== ''
                            ? $attachment['name']
                            : 'Attachment '.($attachmentIndex + 1),
                        'content_type' => is_string($attachment['content_type'] ?? null)
                            ? $attachment['content_type']
                            : 'application/octet-stream',
                        'disposition' => is_string($attachment['disposition'] ?? null)
                            ? $attachment['disposition']
                            : 'attachment',
                        'content_id' => is_string($attachment['content_id'] ?? null)
                            ? $attachment['content_id']
                            : null,
                        'size_bytes' => $sizeBytes,
                        'size_label' => $sizeBytes === null ? 'Size unavailable' : $formatMailBytes($sizeBytes),
                        'download_url' => $downloadable
                            ? route('newdebugbar.mail-attachment', [
                                'profile' => $profileId,
                                'index' => $index,
                                'attachment' => $attachmentIndex,
                            ])
                            : null,
                    ];
                })
                ->all();
            $to = array_values(is_array($preview['to'] ?? null) ? $preview['to'] : []);
            $cc = array_values(is_array($preview['cc'] ?? null) ? $preview['cc'] : []);
            $bcc = array_values(is_array($preview['bcc'] ?? null) ? $preview['bcc'] : []);
            $from = array_values(is_array($preview['from'] ?? null) ? $preview['from'] : []);
            $replyTo = array_values(is_array($preview['reply_to'] ?? null) ? $preview['reply_to'] : []);
            $callsite = is_array($item['callsite'] ?? null) ? $item['callsite'] : null;
            $stack = array_values(is_array($item['stack'] ?? null) ? $item['stack'] : []);
            $source = is_string($item['source'] ?? null) ? $item['source'] : null;
            $mailer = is_string($item['mailer'] ?? null) && $item['mailer'] !== '' ? $item['mailer'] : null;
            $transport = is_string($item['transport'] ?? null) && $item['transport'] !== '' ? $item['transport'] : null;
            $status = (string) ($item['status'] ?? 'sent');
            $statusLabel = [
                'queued' => 'Queued',
                'delayed' => 'Delayed',
                'processing' => 'Processing',
                'sent' => 'Sent',
                'failed' => 'Failed',
                'waiting' => 'Waiting for worker',
            ][$status] ?? ucfirst($status);
            $statusTextClass = [
                'queued' => 'ndb:text-sky-600 ndb:dark:text-sky-300',
                'delayed' => 'ndb:text-amber-600 ndb:dark:text-amber-300',
                'processing' => 'ndb:text-indigo-600 ndb:dark:text-indigo-300',
                'sent' => 'ndb:text-emerald-600 ndb:dark:text-emerald-300',
                'failed' => 'ndb:text-red-600 ndb:dark:text-red-300',
                'waiting' => 'ndb:text-amber-600 ndb:dark:text-amber-300',
            ][$status] ?? 'ndb:text-zinc-600 ndb:dark:text-zinc-300';
            $subject = is_string($preview['subject'] ?? null) && $preview['subject'] !== ''
                ? $preview['subject']
                : ($source === null ? '(No subject)' : class_basename($source));
            $hasHtml = is_string($preview['html'] ?? null);
            $hasText = is_string($preview['text'] ?? null);
            $hasPreview = $hasHtml || $hasText;
            $execution = $index + 1;
            $callsiteLabel = $callsite === null ? 'Source unavailable' : $callsite['file'].':'.$callsite['line'];
            $callsiteShortLabel = $callsite === null
                ? 'Unavailable'
                : basename(str_replace('\\', '/', $callsite['file'])).':'.$callsite['line'];
            $deliveryLabel = $mailer ?? $transport ?? 'Unavailable';

            if ($mailer !== null && $transport !== null && $mailer !== $transport) {
                $deliveryLabel = $mailer.' via '.$transport;
            }

            if ($mailer === null && $transport === null && ($item['connection'] ?? null) !== null) {
                $deliveryLabel = $item['connection'].' on '.(($item['queue'] ?? null) ?: 'default queue');
            }

            $isOrigin = (bool) ($item['is_origin'] ?? false);
            $relatedProfileId = $isOrigin ? ($item['worker_profile_id'] ?? null) : ($item['origin_profile_id'] ?? null);
            $relatedProfileId = is_string($relatedProfileId) && $relatedProfileId !== $profileId ? $relatedProfileId : null;
            $relatedInspector = $isOrigin && $status === 'sent' ? 'mail' : 'queue';
            $attachmentCount = (int) ($item['attachment_count'] ?? count($attachments));
            $downloadableAttachmentCount = count(array_filter(
                $attachments,
                static fn (array $attachment): bool => is_string($attachment['download_url']),
            ));
            $attachmentSummaryLabel = match (true) {
                $attachmentCount === 0 => 'None',
                $downloadableAttachmentCount === $attachmentCount => $attachmentCount.' available',
                $downloadableAttachmentCount > 0 => $downloadableAttachmentCount.' of '.$attachmentCount.' available',
                default => $attachmentCount.' not retained',
            };

            return [
                'execution' => $execution,
                'subject' => $subject,
                'from' => $from,
                'to' => $to,
                'cc' => $cc,
                'bcc' => $bcc,
                'reply_to' => $replyTo,
                'sender' => is_string($preview['sender'] ?? null) ? $preview['sender'] : null,
                'return_path' => is_string($preview['return_path'] ?? null) ? $preview['return_path'] : null,
                'date' => is_string($preview['date'] ?? null) ? $preview['date'] : null,
                'priority' => (int) ($preview['priority'] ?? 3),
                'primary_recipient' => $to[0] ?? $cc[0] ?? $bcc[0]
                    ?? (($item['recipient_count'] ?? 0) > 0
                        ? $item['recipient_count'].' '.\Illuminate\Support\Str::plural('recipient', $item['recipient_count'])
                        : 'Recipient resolved by worker'),
                'status' => $status,
                'status_label' => $statusLabel,
                'status_text_class' => $statusTextClass,
                'duration_ms' => (float) ($item['duration_ms'] ?? 0),
                'duration_label' => \NewDebugBar\Support\DurationFormatter::format($item['duration_ms'] ?? 0),
                'mailer' => $mailer,
                'transport' => $transport,
                'delivery_label' => $deliveryLabel,
                'transport_message_id' => $item['transport_message_id'] ?? null,
                'connection' => $item['connection'] ?? null,
                'queue' => $item['queue'] ?? null,
                'job_id' => $item['job_id'] ?? null,
                'delay_seconds' => $item['delay_seconds'] ?? null,
                'lifecycle' => $item['lifecycle'] ?? null,
                'related_profile_id' => $relatedProfileId,
                'related_inspector' => $relatedInspector,
                'related_label' => $isOrigin
                    ? ($relatedInspector === 'mail' ? 'Open worker preview' : 'Open failed worker')
                    : 'Open request',
                'source' => $source,
                'source_label' => $source === null ? 'Mail message' : \Illuminate\Support\Str::afterLast($source, '\\'),
                'callsite' => $callsite,
                'callsite_label' => $callsiteLabel,
                'callsite_short_label' => $callsiteShortLabel,
                'stack' => $stack,
                'attachments' => $attachments,
                'attachment_count' => $attachmentCount,
                'downloadable_attachment_count' => $downloadableAttachmentCount,
                'attachment_summary_label' => $attachmentSummaryLabel,
                'attachment_bodies_omitted' => (int) ($preview['attachments_omitted'] ?? 0),
                'attachment_metadata_omitted' => (int) ($preview['attachment_metadata_omitted'] ?? 0),
                'addresses_omitted' => (int) ($preview['addresses_omitted'] ?? 0),
                'truncated' => (bool) ($preview['truncated'] ?? false),
                'has_html' => $hasHtml,
                'has_text' => $hasText,
                'html_url' => $hasHtml
                    ? route('newdebugbar.mail-preview', ['profile' => $profileId, 'index' => $index, 'format' => 'html'])
                    : null,
                'text_url' => $hasText
                    ? route('newdebugbar.mail-preview', ['profile' => $profileId, 'index' => $index, 'format' => 'text'])
                    : null,
                'eml_url' => $hasPreview
                    ? route('newdebugbar.mail-preview', ['profile' => $profileId, 'index' => $index, 'format' => 'eml'])
                    : null,
                'search' => mb_strtolower(implode(' ', array_filter([
                    $subject,
                    ...$from,
                    ...$to,
                    ...$cc,
                    ...$bcc,
                    $source,
                    $callsite === null ? null : $callsite['file'],
                    ...array_map(static fn (array $attachment): string => (string) ($attachment['name'] ?? ''), $attachments),
                ]))),
            ];
        })
        ->all();
    $mailFilters = [
        'all' => ['All', count($mailItems)],
        'attachments' => ['Attachments', count(array_filter($mailItems, static fn (array $item): bool => $item['attachment_count'] > 0))],
    ];
?>

<div
    data-ndb-mail
    x-init="refresh()"
    class="ndb:space-y-4 ndb:lg:flex ndb:lg:min-h-0 ndb:lg:flex-1 ndb:lg:flex-col ndb:lg:space-y-0"
>
    <script type="application/json" data-ndb-mail-payload>
        <?php echo e(base64_encode(\Illuminate\Support\Js::encode($mailItems))); ?>

    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mailItems !== []): ?>
        <?php if (isset($component)) { $__componentOriginale995b38613fb96c809a578bd6802fa71 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale995b38613fb96c809a578bd6802fa71 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-workspace','data' => ['frame' => 'top','dataNdbMailWorkspace' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-workspace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['frame' => 'top','data-ndb-mail-workspace' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if (isset($component)) { $__componentOriginal4c4be6d116bb83bcac21444b0b3da76e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c4be6d116bb83bcac21444b0b3da76e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-panel','data' => ['detailOpen' => 'mailDetailOpen','listRef' => 'mailList']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'mailDetailOpen','list-ref' => 'mailList']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('controls', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal400c09e10729bbe23c93989a11b2d5ea = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal400c09e10729bbe23c93989a11b2d5ea = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-list-controls','data' => ['showSearch' => count($mailItems) > 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-list-controls'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(count($mailItems) > 5)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                         <?php $__env->slot('leading', null, []); ?> 
                            <p
                                data-ndb-mail-summary
                                class="ndb:min-w-0 ndb:text-xs ndb:font-semibold ndb:text-zinc-600 ndb:dark:text-zinc-300"
                            >
                                <span data-ndb-mail-summary-count class="ndb:block">
                                    <?php echo e(number_format((int) ($mailSummary['retained_count'] ?? count($mailItems)))); ?> <?php echo e(\Illuminate\Support\Str::plural('message', (int) ($mailSummary['retained_count'] ?? count($mailItems)))); ?>

                                </span>
                                <span
                                    data-ndb-mail-summary-runtime
                                    class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:font-medium ndb:tabular-nums ndb:text-zinc-400"
                                >
                                    <?php echo e(\NewDebugBar\Support\DurationFormatter::format($mailSummary['duration_ms'] ?? 0)); ?> total
                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($mailSummary['dropped_count'] ?? 0) > 0): ?>
                                    <span class="ndb:mt-0.5 ndb:block ndb:text-xs ndb:text-amber-600 ndb:dark:text-amber-300">
                                        <?php echo e(number_format((int) $mailSummary['dropped_count'])); ?> not retained
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('search', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginala8adfb31dbf4f25216bf161856a075c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8adfb31dbf4f25216bf161856a075c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.search-field','data' => ['label' => 'Search captured mail','placeholder' => 'Search subject or recipient','dataNdbMailSearch' => true,'xModel' => 'mailSearch','@input.debounce.100ms' => 'applyMailView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::search-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Search captured mail','placeholder' => 'Search subject or recipient','data-ndb-mail-search' => true,'x-model' => 'mailSearch','@input.debounce.100ms' => 'applyMailView()']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Filter captured mail','dataNdbMailFilter' => true,'xModel' => 'mailFilter','@change' => 'setMailFilter($event.target.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Filter captured mail','data-ndb-mail-filter' => true,'x-model' => 'mailFilter','@change' => 'setMailFilter($event.target.value)']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mailFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter => [$label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($filter); ?>"><?php echo e($label); ?> (<?php echo e($count); ?>)</option>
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

                 <?php $__env->slot('list', null, ['data-ndb-mail-list' => true]); ?> 
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mailItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            data-ndb-mail-item="<?php echo e($message['execution']); ?>"
                            data-ndb-execution="<?php echo e($message['execution']); ?>"
                            data-ndb-attachments="<?php echo e($message['attachment_count'] > 0 ? 'true' : 'false'); ?>"
                            data-ndb-search="<?php echo e($message['search']); ?>"
                            @click="selectMailMessage(<?php echo e($message['execution']); ?>)"
                            :aria-pressed="mailSelected === <?php echo e($message['execution']); ?>"
                            :class="mailSelected === <?php echo e($message['execution']); ?>

                                ? 'ndb:bg-indigo-50/65 ndb:dark:bg-indigo-950/20'
                                : 'ndb:hover:bg-zinc-50/80 ndb:dark:hover:bg-zinc-900/60'"
                            class="ndb:grid ndb:w-full ndb:grid-cols-[minmax(0,1fr)_auto] ndb:items-baseline ndb:gap-x-3 ndb:gap-y-1 ndb:px-3 ndb:py-2.5 ndb:text-left ndb:transition-colors ndb:focus-visible:relative ndb:focus-visible:z-10 ndb:focus-visible:outline-2 ndb:focus-visible:outline-indigo-500 ndb:sm:py-3"
                        >
                            <span
                                data-ndb-mail-list-title
                                class="ndb:min-w-0 ndb:truncate ndb:text-xs ndb:font-bold"
                            ><?php echo e($message['subject']); ?></span>
                            <span
                                data-ndb-mail-list-status
                                class="ndb:justify-self-end ndb:text-xs ndb:font-bold <?php echo e($message['status_text_class']); ?>"
                            ><?php echo e($message['status_label']); ?></span>
                            <span
                                data-ndb-mail-list-recipient
                                class="ndb:col-start-1 ndb:min-w-0 ndb:truncate ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                            >
                                To <?php echo e($message['primary_recipient']); ?>

                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($message['status'], ['sent', 'failed'], true)): ?>
                                <span
                                    data-ndb-mail-list-activity
                                    class="ndb:col-start-2 ndb:justify-self-end ndb:text-right ndb:text-xs ndb:font-semibold ndb:tabular-nums ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                >
                                    <?php echo e($message['duration_label']); ?>

                                </span>
                            <?php elseif(($message['delay_seconds'] ?? null) > 0): ?>
                                <span
                                    data-ndb-mail-list-activity
                                    class="ndb:col-start-2 ndb:justify-self-end ndb:text-right ndb:text-xs ndb:font-semibold ndb:text-zinc-400"
                                >
                                    <?php echo e($message['delay_seconds']); ?> s delay
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 <?php $__env->endSlot(); ?>

                 <?php $__env->slot('empty', null, ['x-show.important' => 'visibleMailCount === 0']); ?> 
                    <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No mail matches these filters.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No mail matches these filters.']); ?>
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

            <?php if (isset($component)) { $__componentOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6fc8207e7d08c2be3bee2efb5c07b5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-pane','data' => ['detailOpen' => 'mailDetailOpen','detailRef' => 'mailDetail','detailLabel' => 'Selected mail details','backLabel' => 'Messages','closeAction' => 'mailDetailOpen = false','dataNdbMailDetail' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-pane'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['detail-open' => 'mailDetailOpen','detail-ref' => 'mailDetail','detail-label' => 'Selected mail details','back-label' => 'Messages','close-action' => 'mailDetailOpen = false','data-ndb-mail-detail' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                 <?php $__env->slot('back', null, []); ?> 
                    <?php if (isset($component)) { $__componentOriginal12f0140d5c3064a6e97e1acc82652985 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal12f0140d5c3064a6e97e1acc82652985 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-back','data' => ['dataNdbMailDetailBack' => true,'@click' => 'mailDetailOpen = false','label' => 'Messages']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-ndb-mail-detail-back' => true,'@click' => 'mailDetailOpen = false','label' => 'Messages']); ?>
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

                <template x-if="selectedMailMessage">
                    <div class="ndb:flex ndb:flex-col">
                        <?php if (isset($component)) { $__componentOriginal3300d051c9229123607edcfdfe4dd494 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3300d051c9229123607edcfdfe4dd494 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mail-header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mail-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3300d051c9229123607edcfdfe4dd494)): ?>
<?php $attributes = $__attributesOriginal3300d051c9229123607edcfdfe4dd494; ?>
<?php unset($__attributesOriginal3300d051c9229123607edcfdfe4dd494); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3300d051c9229123607edcfdfe4dd494)): ?>
<?php $component = $__componentOriginal3300d051c9229123607edcfdfe4dd494; ?>
<?php unset($__componentOriginal3300d051c9229123607edcfdfe4dd494); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.inspector-detail-tabs','data' => ['label' => 'Mail detail','align' => 'left','dataNdbMailDetailTabs' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::inspector-detail-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mail detail','align' => 'left','data-ndb-mail-detail-tabs' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['preview' => ['Preview', 'eye'], 'message' => ['Message', 'mail'], 'source' => ['Source', 'code']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbMailDetailTab' => ''.e($tab).'','xShow.important' => ''.e($tab === 'source' ? 'selectedMailHasSource' : 'true').'','@click' => 'setMailDetailTab('.e(\Illuminate\Support\Js::from($tab)).')',':ariaPressed' => 'mailDetailTab === '.e(\Illuminate\Support\Js::from($tab)).'','ariaLabel' => ''.e($label).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-mail-detail-tab' => ''.e($tab).'','x-show.important' => ''.e($tab === 'source' ? 'selectedMailHasSource' : 'true').'','@click' => 'setMailDetailTab('.e(\Illuminate\Support\Js::from($tab)).')',':aria-pressed' => 'mailDetailTab === '.e(\Illuminate\Support\Js::from($tab)).'','aria-label' => ''.e($label).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => ''.e($icon).'','size' => '3.5','dataNdbMailDetailTabIcon' => ''.e($tab).'','class' => 'ndb:sm:hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($icon).'','size' => '3.5','data-ndb-mail-detail-tab-icon' => ''.e($tab).'','class' => 'ndb:sm:hidden']); ?>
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
                                    <span class="ndb:hidden ndb:sm:inline"><?php echo e($label); ?></span>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $attributes = $__attributesOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__attributesOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $component = $__componentOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__componentOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                             <?php $__env->slot('aside', null, ['data-ndb-mail-preview-controls' => true,'x-show.important' => '
                                    mailDetailTab === \'preview\' &&
                                    (selectedMailMessage.has_html || selectedMailMessage.has_text)
                                ','class' => 'ndb:flex ndb:items-center ndb:gap-2']); ?> 
                                <?php if (isset($component)) { $__componentOriginal40182f38a76530fb5c4f622ced947a81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal40182f38a76530fb5c4f622ced947a81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tabs','data' => ['label' => 'Mail preview width','variant' => 'segmented',':ariaDisabled' => 'mailPreviewFormat === \'text\'','dataNdbMailPreviewViewportControl' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mail preview width','variant' => 'segmented',':aria-disabled' => 'mailPreviewFormat === \'text\'','data-ndb-mail-preview-viewport-control' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['desktop' => ['Desktop preview', 'monitor'], 'mobile' => ['Mobile preview', 'smartphone']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $viewport => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php if (isset($component)) { $__componentOriginal853aa2719cefae8a198be3b8a616156c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal853aa2719cefae8a198be3b8a616156c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.filter-tab','data' => ['variant' => 'segmented','dataNdbMailPreviewViewport' => ''.e($viewport).'','@click' => 'setMailPreviewViewport('.e(\Illuminate\Support\Js::from($viewport)).')',':disabled' => 'mailPreviewFormat === \'text\'',':ariaPressed' => 'mailPreviewViewport === '.e(\Illuminate\Support\Js::from($viewport)).'','ariaLabel' => ''.e($label).'','title' => ''.e($label).'','class' => 'ndb:size-7 ndb:p-0 ndb:disabled:pointer-events-none ndb:disabled:opacity-40']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::filter-tab'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'segmented','data-ndb-mail-preview-viewport' => ''.e($viewport).'','@click' => 'setMailPreviewViewport('.e(\Illuminate\Support\Js::from($viewport)).')',':disabled' => 'mailPreviewFormat === \'text\'',':aria-pressed' => 'mailPreviewViewport === '.e(\Illuminate\Support\Js::from($viewport)).'','aria-label' => ''.e($label).'','title' => ''.e($label).'','class' => 'ndb:size-7 ndb:p-0 ndb:disabled:pointer-events-none ndb:disabled:opacity-40']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => ''.e($icon).'','size' => '3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($icon).'','size' => '3']); ?>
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
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $attributes = $__attributesOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__attributesOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal853aa2719cefae8a198be3b8a616156c)): ?>
<?php $component = $__componentOriginal853aa2719cefae8a198be3b8a616156c; ?>
<?php unset($__componentOriginal853aa2719cefae8a198be3b8a616156c); ?>
<?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $attributes = $__attributesOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__attributesOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal40182f38a76530fb5c4f622ced947a81)): ?>
<?php $component = $__componentOriginal40182f38a76530fb5c4f622ced947a81; ?>
<?php unset($__componentOriginal40182f38a76530fb5c4f622ced947a81); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbbbd32615ebe9bd0ae27fd7dc9109f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.select-field','data' => ['label' => 'Mail preview format','xShow' => 'selectedMailMessage.has_html && selectedMailMessage.has_text','dataNdbMailPreviewFormat' => true,'xModel' => 'mailPreviewFormat','@change' => 'setMailPreviewFormat($event.target.value)','class' => 'ndb:w-20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mail preview format','x-show' => 'selectedMailMessage.has_html && selectedMailMessage.has_text','data-ndb-mail-preview-format' => true,'x-model' => 'mailPreviewFormat','@change' => 'setMailPreviewFormat($event.target.value)','class' => 'ndb:w-20']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <option value="html" :disabled="! selectedMailMessage.has_html">HTML</option>
                                    <option value="text" :disabled="! selectedMailMessage.has_text">Text</option>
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
<?php if (isset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $attributes = $__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__attributesOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8)): ?>
<?php $component = $__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8; ?>
<?php unset($__componentOriginal9a6c3d7cc8bdddc6b07f8d1d1b34fbe8); ?>
<?php endif; ?>

                        <template x-if="mailDetailTab === 'preview'">
                            <div data-ndb-mail-detail-panel="preview" class="ndb:flex ndb:flex-col">
                                <div
                                    data-ndb-mail-preview-surface
                                    class="ndb:flex ndb:bg-zinc-100/70 ndb:p-3 ndb:dark:bg-zinc-950/65"
                                >
                                    <template x-if="selectedMailMessage.has_html || selectedMailMessage.has_text">
                                        <div
                                            data-ndb-mail-preview-canvas
                                            :class="mailPreviewFormat === 'html' && mailPreviewViewport === 'mobile'
                                                ? 'ndb:max-w-[23.4375rem]'
                                                : 'ndb:max-w-none'"
                                            class="ndb:relative ndb:mx-auto ndb:h-80 ndb:w-full ndb:flex-1 ndb:overflow-hidden ndb:transition-[max-width]"
                                        >
                                            <iframe
                                                x-ref="mailPreviewFrame"
                                                data-ndb-mail-preview-frame
                                                :src="mailPreviewUrl()"
                                                :title="'Preview of ' + selectedMailMessage.subject"
                                                x-init="connectMailPreviewFrame($el)"
                                                @load="resizeMailPreviewFrame($event.currentTarget)"
                                                sandbox="allow-scripts"
                                                referrerpolicy="no-referrer"
                                                class="ndb:absolute ndb:top-0 ndb:left-1/2 ndb:block ndb:h-80 ndb:w-full ndb:max-w-none ndb:origin-top ndb:box-border ndb:rounded-lg ndb:border ndb:border-zinc-200 ndb:bg-white ndb:shadow-sm"
                                            ></iframe>
                                        </div>
                                    </template>
                                    <template x-if="! selectedMailMessage.has_html && ! selectedMailMessage.has_text">
                                        <div class="ndb:m-auto ndb:flex ndb:min-h-80 ndb:w-full ndb:flex-col ndb:items-center ndb:justify-center ndb:rounded-lg ndb:border ndb:border-dashed ndb:border-zinc-300 ndb:bg-white/55 ndb:px-6 ndb:py-10 ndb:text-center ndb:dark:border-zinc-700 ndb:dark:bg-zinc-900/45">
                                            <span class="ndb:grid ndb:size-9 ndb:place-items-center ndb:rounded-xl ndb:bg-zinc-100 ndb:text-zinc-400 ndb:dark:bg-zinc-800">
                                                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'mail','size' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mail','size' => '4']); ?>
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
                                            <p
                                                class="ndb:mt-3 ndb:text-xs ndb:font-bold"
                                                x-text="
                                                    selectedMailMessage.status === 'failed'
                                                        ? 'The worker failed before a preview was created.'
                                                        : 'The preview is created when the worker sends this message.'
                                                "
                                            ></p>
                                            <p
                                                x-show="
                                                    ['queued', 'delayed', 'processing', 'waiting'].includes(
                                                        selectedMailMessage.status,
                                                    )
                                                "
                                                class="ndb:mt-1 ndb:text-xs ndb:text-zinc-500 ndb:dark:text-zinc-400"
                                                x-text="selectedMailMessage.status_label"
                                            ></p>
                                            <button
                                                x-show.important="selectedMailMessage.related_profile_id"
                                                type="button"
                                                data-ndb-mail-related-profile
                                                @click="
                                                    inspector.openRelatedProfile(
                                                        selectedMailMessage.related_profile_id,
                                                        selectedMailMessage.related_inspector,
                                                    )
                                                "
                                                class="ndb:mt-4 ndb:inline-flex ndb:h-9 ndb:items-center ndb:gap-2 ndb:rounded-lg ndb:bg-indigo-600 ndb:px-3 ndb:text-xs ndb:font-bold ndb:text-white ndb:transition ndb:hover:bg-indigo-500 ndb:focus-visible:outline-2 ndb:focus-visible:outline-offset-2 ndb:focus-visible:outline-indigo-500"
                                            >
                                                <span x-text="selectedMailMessage.related_label"></span>
                                                <?php if (isset($component)) { $__componentOriginal0d87133d9361c0f21fbbf537c41e95bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d87133d9361c0f21fbbf537c41e95bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.icon','data' => ['name' => 'external-link','size' => '3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external-link','size' => '3.5']); ?>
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
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <?php if (isset($component)) { $__componentOriginal192f0465e93af3b57a97cb7f9601d787 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal192f0465e93af3b57a97cb7f9601d787 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.mail-message-details','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::mail-message-details'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal192f0465e93af3b57a97cb7f9601d787)): ?>
<?php $attributes = $__attributesOriginal192f0465e93af3b57a97cb7f9601d787; ?>
<?php unset($__attributesOriginal192f0465e93af3b57a97cb7f9601d787); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal192f0465e93af3b57a97cb7f9601d787)): ?>
<?php $component = $__componentOriginal192f0465e93af3b57a97cb7f9601d787; ?>
<?php unset($__componentOriginal192f0465e93af3b57a97cb7f9601d787); ?>
<?php endif; ?>
                    </div>
                </template>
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
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal59bdce8317e96d0061d93be021ef628a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal59bdce8317e96d0061d93be021ef628a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'newdebugbar::components.empty-state','data' => ['label' => 'No mail was sent or queued.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newdebugbar::empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'No mail was sent or queued.']); ?>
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
<?php /**PATH D:\Projects\www\college_erp\vendor\newdebugbar\newdebugbar\resources\views\livewire\inspectors\mail.blade.php ENDPATH**/ ?>