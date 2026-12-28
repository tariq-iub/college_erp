<?php

namespace Modules\IdentityAccess\Services;

use App\Contracts\DashboardSource;
use Modules\IdentityAccess\Models\Role;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        return ['roles' => Role::where('is_active', true)->count()];
    }
}
