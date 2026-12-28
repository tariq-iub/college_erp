<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Academic Transcript</title>
@unless ($isPdf) @include('partials.favicon') @endunless
@include('examinations::partials.document-head')</head><body>
@unless ($isPdf)<div class="toolbar"><button type="button" onclick="window.print()">Print</button> @if ($transcript->published_on)<a href="{{ route('examinations.transcripts.pdf', $transcript->registration->id) }}">Download PDF</a>@endif</div>@endunless
@include('examinations::partials.letterhead')
<div class="heading">Academic Transcript</div>
<table class="grid">
    <tr><th>Student</th><td>{{ $transcript->student?->name }}</td><th>College Roll Number</th><td>{{ $transcript->registration->college_roll_number ?? '—' }}</td></tr>
    <tr><th>Father's Name</th><td>{{ $transcript->student?->father_name ?? '—' }}</td><th>University Roll Number</th><td>{{ $transcript->registration->roll_no ?? '—' }}</td></tr>
    <tr><th>Program</th><td>{{ collect([$transcript->program?->program, $transcript->program?->session])->filter()->join(', ') }}</td><th>Registration Number</th><td>{{ $transcript->registration->registration_no ?? '—' }}</td></tr>
    <tr><th>University</th><td colspan="3">{{ $transcript->program?->university ?? '—' }}</td></tr>
</table>
@foreach ($transcript->semesters as $semester)
    <div class="semester">
        <h2>Semester {{ $semester->number }}: GPA {{ $semester->gpa !== null ? number_format($semester->gpa, 2) : '—' }}, CGPA {{ $semester->cgpa !== null ? number_format($semester->cgpa, 2) : '—' }}, {{ \Modules\Examinations\Services\TranscriptService::STATUSES[$semester->status] }}</h2>
        @include('examinations::partials.semester', ['class' => 'grid'])
    </div>
@endforeach
<p><strong>CGPA: {{ $transcript->cgpa !== null ? number_format($transcript->cgpa, 2) : '—' }}</strong> · Credits Passed: {{ $transcript->credits }}</p>
<table class="signatures"><tr><td><span>Prepared By</span></td><td><span>Checked By</span></td><td><span>Principal</span></td></tr></table>
<p class="note">This transcript covers results published up to {{ $transcript->published_on ? format_date($transcript->published_on) : '—' }}. The university's own transcript is the final record. Printed on {{ format_date(now()) }}.</p>
</body></html>
