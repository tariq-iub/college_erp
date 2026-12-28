<?php

namespace Modules\Alerts\Services;

class PhoneNumber
{
    /** The number in international form, such as +923001234567, or null when a message cannot be sent to it. */
    public static function international(?string $number): ?string
    {
        $number = trim((string) $number);
        $digits = preg_replace('/\D/', '', $number);
        if (preg_match('/^(?:0|0092|92)?(3\d{9})$/', $digits, $match)) return '+92'.$match[1];
        if (str_starts_with($digits, '00')) [$number, $digits] = ['+', substr($digits, 2)];
        // Other Pakistani numbers are landlines or mistyped mobiles.
        if (! str_starts_with($number, '+') || str_starts_with($digits, '92')) return null;

        return preg_match('/^[1-9]\d{7,14}$/', $digits) ? '+'.$digits : null;
    }
}
