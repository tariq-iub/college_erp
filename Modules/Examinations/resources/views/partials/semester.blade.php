<table class="{{ $class }}" aria-label="Results of Semester {{ $semester->number }}">
    <thead><tr><th scope="col">Code</th><th scope="col">Course</th><th scope="col">Credits</th><th scope="col">Marks</th><th scope="col">Grade</th><th scope="col">Points</th><th scope="col">Result</th></tr></thead>
    <tbody>
    @foreach ($semester->courses as $course)
        @php($result = $course->result)
        <tr>
            <td>{{ $course->code }}</td><td>{{ $course->title }}</td><td>{{ $course->credits }}</td>
            <td>{{ ! $result ? '—' : ($result->is_absent ? 'Absent' : $result->sessional_marks + $result->final_marks.' / '.($result->paper->sessional_total + $result->paper->final_total)) }}</td>
            <td>{{ $result?->grade ?? '—' }}</td><td>{{ $result ? number_format($result->grade_points, 2) : '—' }}</td>
            <td>{{ ! $result ? 'Awaited' : ($result->is_passing ? 'Pass' : 'Fail') }}{{ $result?->paper->exam->kind === 'supply' ? ' (Supply Exam)' : '' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
