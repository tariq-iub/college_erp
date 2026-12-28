<?php

namespace Modules\DataLibrary\Services;

use App\Contracts\DashboardSource;
use Modules\DataLibrary\Models\StudentDocumentType;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        return ['types' => StudentDocumentType::where('is_active', true)->pluck('id')->all()];
    }
}
