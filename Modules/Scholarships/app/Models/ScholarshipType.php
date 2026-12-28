<?php

namespace Modules\Scholarships\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarshipType extends Model
{
    public const KINDS = ['percent' => 'Percentage of the Semester Bill', 'amount' => 'Fixed Amount per Semester'];

    protected $fillable = ['name', 'kind', 'value', 'is_active'];

    protected function casts(): array
    {
        return ['value' => 'integer', 'is_active' => 'boolean'];
    }

    public static function label(string $kind, int $value): string
    {
        return $kind === 'percent' ? $value.'%' : format_currency($value);
    }
}
