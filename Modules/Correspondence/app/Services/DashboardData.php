<?php

namespace Modules\Correspondence\Services;

use App\Contracts\DashboardSource;
use Modules\Correspondence\Models\OfficialLetter;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'notices') {
            return ['notices' => OfficialLetter::whereIn('category', ['notice', 'circular'])
                ->where('status', 'sent')->latest('letter_date')->limit(6)
                ->get(['id', 'subject', 'letter_date', 'category'])->toArray()];
        }
        $counts = OfficialLetter::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'sent' => $counts['sent'] ?? 0, 'drafts' => $counts['draft'] ?? 0,
            'letters' => $panel === 'summary' ? [] : OfficialLetter::latest('id')->limit(6)
                ->get(['id', 'reference_number', 'subject', 'source_type', 'status'])->toArray(),
        ];
    }
}
