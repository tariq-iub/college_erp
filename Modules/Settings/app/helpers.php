<?php

use Illuminate\Support\Carbon;
use Modules\Settings\Services\SettingsService;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed { return app(SettingsService::class)->get($key, $default); }
}
if (! function_exists('format_currency')) {
    function format_currency($amount): string {
        $number = number_format((float) $amount, 2);
        $symbol = setting('currency_symbol', 'PKR');
        return setting('currency_position', 'left') === 'right' ? "$number $symbol" : "$symbol $number";
    }
}
if (! function_exists('format_date')) {
    function format_date($date): string { return $date ? Carbon::parse($date)->format(setting('date_format', 'd-m-Y')) : '—'; }
}
if (! function_exists('format_time')) {
    function format_time($time): string { return $time ? Carbon::parse($time)->format(setting('time_format', 'H:i')) : '—'; }
}
