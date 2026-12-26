<x-status-badge :active="['pass' => true, 'supply' => false, 'fail' => false, 'pending' => null][$status]" :label="\Modules\Examinations\Services\TranscriptService::STATUSES[$status]" />
