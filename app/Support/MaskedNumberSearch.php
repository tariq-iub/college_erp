<?php
namespace App\Support;

class MaskedNumberSearch
{
    public static function addAlternatives($query, string $search, array $columns): void
    {
        if (! preg_match('/^[0-9\s()\-]+$/', $search)) return;
        $digits = preg_replace('/\D/', '', $search);
        if (strlen($digits) < 3) return;
        foreach ($columns as $column) {
            if (! in_array($column, ['cnic', 'contact_no', 'phone'], true)) continue;
            $query->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE($column, '-', ''), ' ', ''), '(', ''), ')', '') LIKE ?", ['%'.$digits.'%']);
        }
    }
}
