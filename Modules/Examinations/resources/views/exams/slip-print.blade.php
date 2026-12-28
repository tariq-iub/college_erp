<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Roll Number Slip</title>
@unless ($isPdf) @include('partials.favicon') @endunless
@include('examinations::partials.document-head')</head><body>
@unless ($isPdf)<div class="toolbar"><button type="button" onclick="window.print()">Print</button></div>@endunless
@foreach ($slips as $slip)
    <div class="page">
        @include('examinations::partials.letterhead')
        <div class="heading">Roll Number Slip</div>
        <table><tr><td>
            <table class="grid">
                <tr><th>Exam</th><td>{{ $exam->title }} ({{ $exam::KINDS[$exam->kind] }})</td></tr>
                <tr><th>Program</th><td>{{ collect([$program?->program, $program?->session, 'Semester '.$exam->semester_number])->filter()->join(', ') }}</td></tr>
                <tr><th>Student</th><td>{{ $slip->student->name }}</td></tr>
                <tr><th>Father's Name</th><td>{{ $slip->student->father_name ?? '—' }}</td></tr>
                <tr><th>College Roll Number</th><td>{{ $slip->student->college_roll_number ?? '—' }}</td></tr>
                <tr><th>University Roll Number</th><td>{{ $slip->student->roll_no ?? '—' }}</td></tr>
                <tr><th>Registration Number</th><td>{{ $slip->student->registration_no ?? '—' }}</td></tr>
            </table>
        </td><td style="width: 36mm; padding-left: 5mm; vertical-align: top"><div class="photo"><br><br><br>Photograph</div></td></tr></table>
        <br>
        <table class="grid"><thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Venue</th></tr></thead><tbody>
            @foreach ($slip->papers as $paper)<tr><td>{{ $courses[$paper->course_id]->code }} — {{ $courses[$paper->course_id]->title }}</td><td>{{ $paper->held_on ? format_date($paper->held_on) : '—' }}</td><td>{{ format_time($paper->starts_at) }} – {{ format_time($paper->ends_at) }}</td><td>{{ $paper->venue ?? '—' }}</td></tr>@endforeach
        </tbody></table>
        @if ($exam->instructions)<p><strong>Instructions</strong><br>{!! nl2br(e($exam->instructions)) !!}</p>@endif
        <table class="signatures"><tr><td><span>Student</span></td><td></td><td><span>Controller of Examinations</span></td></tr></table>
    </div>
@endforeach
</body></html>
