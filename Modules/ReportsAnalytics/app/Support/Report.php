<?php

namespace Modules\ReportsAnalytics\Support;

/** A finished report: headings, rows, and optional totals, ready for the screen or a CSV file. */
class Report
{
    /**
     * @param  array<int, string>  $columns
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, string|int|float|null>|null  $totals  A last row.
     */
    public function __construct(public string $title, public string $note, public array $columns, public array $rows, public ?array $totals = null) {}

    /** Columns whose values are all numbers are shown on the right. */
    public function isNumeric(int $column): bool
    {
        $values = array_filter(array_column($this->rows, $column), fn ($value) => $value !== null);

        return $values !== [] && array_filter($values, 'is_string') === [];
    }
}
