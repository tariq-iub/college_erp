@if ($sessionProgram->isPlanLocked())
    <div class="alert alert-info" role="status">
        This study plan was locked on {{ format_date($sessionProgram->plan_locked_at) }}{{ $sessionProgram->planLockedBy ? ' by '.$sessionProgram->planLockedBy->name : '' }}. Courses cannot be changed, but outlines can still be uploaded.
    </div>
@elseif ($hasRegistrations && $state['mapped'])
    <div class="alert alert-warning" role="status">Students are registered in this program. Lock the study plan to prevent accidental changes.</div>
@endif
@if ($cloneSources->isNotEmpty())
    <form method="POST" action="{{ route('study-plans.clone', $sessionProgram) }}" class="card mb-4">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Clone Study Plan</h2></div>
        <div class="card-body">
            <label class="form-label" for="source_id">Copy Courses From</label>
            <select id="source_id" name="source_id" class="form-select" required>
                <option value="">Select Study Plan</option>
                @foreach ($cloneSources as $source)
                    <option value="{{ $source->id }}" @selected((string) old('source_id') === (string) $source->id)>{{ collect([$source->program?->title, $source->academicSession?->name, $source->university?->name])->filter()->join(' — ') }} ({{ $source->session_program_courses_count }} {{ Str::plural('course', $source->session_program_courses_count) }})</option>
                @endforeach
            </select>
            <div class="form-check mt-3">
                <input type="hidden" name="with_outlines" value="0">
                <input class="form-check-input" type="checkbox" id="with_outlines" name="with_outlines" value="1" @checked(old('with_outlines', true))>
                <label class="form-check-label" for="with_outlines">Copy Course Outlines</label>
            </div>
            <p class="form-text mb-0">Courses already in this plan stay as they are. Inactive and deleted courses are left out.</p>
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-copy me-2" aria-hidden="true"></i>Clone Study Plan</button></div>
    </form>
@endif
