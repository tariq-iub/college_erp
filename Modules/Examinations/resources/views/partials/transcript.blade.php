<section class="card mb-4">
    <div class="card-header"><h2 class="fs-17 mb-0">{{ $heading ?? 'Summary' }}</h2></div>
    <div class="card-body"><div class="row g-3">
        <div class="col-md-3"><small class="text-muted d-block">CGPA</small><span class="fs-4 fw-bold">{{ $transcript->cgpa !== null ? number_format($transcript->cgpa, 2) : '—' }}</span></div>
        <div class="col-md-3"><small class="text-muted d-block">Credits Passed</small><span class="fs-4 fw-bold">{{ $transcript->credits }}</span></div>
        <div class="col-md-6"><small class="text-muted d-block">Courses Still to Pass</small>{{ collect($transcript->outstanding)->map(fn ($course) => $course->code.' — '.$course->title)->join(', ') ?: 'None' }}</div>
    </div></div>
    @isset($download)@if ($transcript->published_on)<div class="card-footer text-end"><a href="{{ $download }}" class="btn btn-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download Transcript</a></div>@endif @endisset
</section>
@forelse ($transcript->semesters as $semester)
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><div><h3 class="fs-17 mb-1">Semester {{ $semester->number }}</h3><p class="small text-muted mb-0">GPA {{ $semester->gpa !== null ? number_format($semester->gpa, 2) : '—' }} · CGPA {{ $semester->cgpa !== null ? number_format($semester->cgpa, 2) : '—' }} · {{ $semester->credits }} credits</p></div>@include('examinations::partials.status', ['status' => $semester->status])</div>
        <div class="card-body p-0"><div class="table-responsive">@include('examinations::partials.semester', ['class' => 'table erp-directory-table mb-0 align-middle'])</div></div>
    </section>
@empty
    <div class="card mb-4"><div class="card-body text-center text-muted py-5">Published semester results and transcripts will appear here.</div></div>
@endforelse
