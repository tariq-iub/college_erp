{{ ! $assessment->marks_released_at ? 'Not Released' : ($work?->is_absent ? 'Absent' : ($work?->marks !== null ? $work->marks.' / '.$assessment->total_marks : '—')) }}
