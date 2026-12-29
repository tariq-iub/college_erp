@props(['title', 'icon' => 'inbox', 'text' => null])
<div {{ $attributes->class('dash-empty') }}>
    <i class="ti ti-{{ $icon }}" aria-hidden="true"></i>
    <strong>{{ $title }}</strong>
    @if ($text)<p>{{ $text }}</p>@endif
    {{ $slot }}
</div>
