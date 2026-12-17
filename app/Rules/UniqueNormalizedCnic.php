<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UniqueNormalizedCnic implements ValidationRule
{
    public function __construct(private string $table, private ?int $ignoreId = null)
    {
        if (! in_array($table, ['students', 'employees'], true)) throw new \InvalidArgumentException('Unsupported CNIC table.');
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^[0-9\s()\-]+$/', $value)) return;
        $digits = preg_replace('/\D/', '', $value);
        if (strlen($digits) !== 13) return;
        $query = DB::table($this->table)->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cnic, '-', ''), ' ', ''), '(', ''), ')', '') = ?", [$digits]);
        if ($this->ignoreId !== null) $query->where('id', '!=', $this->ignoreId);
        if ($query->exists()) $fail('The CNIC has already been taken.');
    }
}
