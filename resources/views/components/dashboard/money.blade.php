@props(['amount' => 0])
@php
    $value = (float) $amount;
    $right = setting('currency_position', 'left') === 'right';
    $digits = number_format(abs($value), fmod($value, 1.0) === 0.0 ? 0 : 2);
@endphp
<span {{ $attributes->class(['dash-money', 'is-right' => $right]) }}><span class="dash-currency">{{ setting('currency_symbol', 'PKR') }}</span> <span class="dash-amount">{{ $value < 0 ? '−' : '' }}{{ $digits }}</span></span>
