@props(['variant' => 'full', 'label' => null])
{{-- The CampusOne logo. "mark" is logo.webp, "wordmark" the name, and "full" both side by side. The wordmark and the tile behind the mark follow the --brand-* tokens. --}}
@if ($variant === 'full')
<span {{ $attributes->class(['brand-logo', 'brand-logo--full']) }} @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    <x-brand-logo variant="mark" />
    <x-brand-logo variant="wordmark" />
</span>
@elseif ($variant === 'mark')
<img {{ $attributes->class(['brand-logo', 'brand-logo--mark']) }} src="{{ asset('assets/img/logo.webp') }}" width="64" height="64" alt="{{ $label }}">
@else
<svg {{ $attributes->class(['brand-logo', 'brand-logo--wordmark']) }} xmlns="http://www.w3.org/2000/svg" viewBox="76 10 250 44" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" focusable="false" @endif>
    <g fill="none" stroke-width="4.8" stroke-linecap="round" stroke-linejoin="round"><path class="brand-logo-ink" d="M102 20A12.7 12.7 0 1 0 102 38M127.3 25.1V41.7M127.3 33.4A8.3 8.3 0 1 1 110.7 33.4A8.3 8.3 0 1 1 127.3 33.4M138 25.1V41.7M138 31A5.8 5.8 0 0 1 149.6 31V41.7M149.6 31A5.8 5.8 0 0 1 161.2 31V41.7M172 25.1V50.5M188.6 33.4A8.3 8.3 0 1 1 172 33.4A8.3 8.3 0 1 1 188.6 33.4M199.5 25.1V34.3A7.4 7.4 0 0 0 214.3 34.3V25.1M214.3 34V41.7M237 28.2C235.6 26 233.4 25.1 231 25.1C227.6 25.1 225.2 26.7 225.2 29.3C225.2 35.1 237.4 31.7 237.4 37.5C237.4 40.2 234.8 41.7 231.2 41.7C228.3 41.7 226 40.6 224.6 38.3"/><path class="brand-logo-accent" d="M271.7 29A12.7 12.7 0 1 1 246.3 29A12.7 12.7 0 1 1 271.7 29M282 25.1V41.7M282 32.5A7.4 7.4 0 0 1 296.8 32.5V41.7M306.6 33.4H322.4A8.1 8.1 0 1 0 319.6 39.6"/></g>
</svg>
@endif
