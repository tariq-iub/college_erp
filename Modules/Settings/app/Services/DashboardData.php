<?php

namespace Modules\Settings\Services;

use App\Contracts\DashboardSource;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        $institution = app(SettingsService::class)->institution();

        return ['institution' => $institution?->is_active ? $institution->name : null, 'address' => $institution?->address];
    }
}
