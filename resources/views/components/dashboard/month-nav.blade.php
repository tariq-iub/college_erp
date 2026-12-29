{{-- Month links work without JavaScript; dashboard.js replaces only the widget. --}}
@props(['data'])
@php($url = fn ($month) => request()->fullUrlWithQuery([$data['widget'] => $month]).'#dash-'.$data['widget'])
<div class="dash-month">
    <a href="{{ $url($data['previous']) }}" data-dash-month="{{ $data['previous'] }}" data-dash-widget="{{ $data['widget'] }}" aria-label="Previous Month" title="Previous Month"><i class="ti ti-chevron-left" aria-hidden="true"></i></a>
    <span aria-live="polite">{{ $data['monthShort'] }}</span>
    @if ($data['next'])
        <a href="{{ $url($data['next']) }}" data-dash-month="{{ $data['next'] }}" data-dash-widget="{{ $data['widget'] }}" aria-label="Next Month" title="Next Month"><i class="ti ti-chevron-right" aria-hidden="true"></i></a>
    @else
        <span class="is-disabled" aria-hidden="true"><i class="ti ti-chevron-right"></i></span>
    @endif
</div>
