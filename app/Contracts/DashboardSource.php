<?php

namespace App\Contracts;

interface DashboardSource
{
    /** Return only scalar values, arrays and plain objects for this panel. */
    public function read(string $panel, int $userId, array $context): array;
}
