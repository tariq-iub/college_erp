<?php

namespace Modules\Examinations\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Modules\Examinations\Models\Exam;

/** The CSV sheet with the marks of a whole exam: one row per student, and columns per paper. */
class MarkSheet
{
    private const ID_COLUMNS = ['College Roll Number' => 'college_roll_number', 'Roll Number' => 'roll_no', 'Registration Number' => 'registration_no'];

    private const MAX_ERRORS = 10;

    public function __construct(private ExamService $exams) {}

    /** @return array<int, array<int, string>> The sheet with the marks entered so far. */
    public function rows(Exam $exam): array
    {
        $candidates = $this->exams->candidates($exam);
        $columns = $this->columns($exam);
        $results = $exam->results()->get()->groupBy('paper_id')->map->keyBy('course_registration_id');
        $rows = [];
        foreach ($exam->papers as $paper) {
            $carried = $this->exams->carriedMarks($exam, $paper, $candidates[$paper->id]);
            foreach ($candidates[$paper->id] as $candidate) {
                $rows[$candidate->registration_id] ??= [$candidate->college_roll_number, $candidate->roll_no, $candidate->registration_no, $candidate->name] + array_fill(4, count($columns), '');
                $result = $results[$paper->id][$candidate->id] ?? null;
                foreach (array_values($columns) as $index => [$paperId, $part]) {
                    if ($paperId !== $paper->id) continue;
                    $rows[$candidate->registration_id][4 + $index] = $part === 'final_marks' && $result?->is_absent ? 'A' : ($result ? $result->$part : ($part === 'sessional_marks' ? $carried[$candidate->id] ?? '' : ''));
                }
            }
        }

        return [[...array_keys(self::ID_COLUMNS), 'Student', ...array_keys($columns)], ...array_map(fn ($row) => array_map($this->safe(...), $row), array_values($rows))];
    }

    /**
     * Read an uploaded sheet. Blank cells leave marks as they are.
     *
     * @return array<int, array<int, array{sessional_marks: ?float, final_marks: ?float, is_absent: bool}>> Rows keyed by paper ID and course registration ID.
     */
    public function read(UploadedFile $file, Exam $exam, Collection $candidates): array
    {
        $lines = $this->lines($file);
        $header = array_map(fn ($cell) => mb_strtolower(trim((string) $cell)), array_shift($lines) ?? []);
        $columns = array_change_key_case($this->columns($exam));
        $ids = array_change_key_case(self::ID_COLUMNS);
        $unknown = array_diff($header, array_keys($columns), array_keys($ids), ['student', '']);
        if ($unknown) $this->fail(['Unknown column: '.implode(', ', $unknown).'. Use the headings of the downloaded sheet.']);
        if (count(array_unique(array_filter($header))) !== count(array_filter($header))) $this->fail(['The sheet has the same column twice.']);
        if (! array_intersect($header, array_keys($ids))) $this->fail(['Include a College Roll Number, Roll Number, or Registration Number column.']);

        $students = $candidates->flatten(1)->unique('registration_id');
        $existing = $exam->results()->get()->groupBy('paper_id')->map->keyBy('course_registration_id');
        $papers = $exam->papers->keyBy('id');
        $byRegistration = $candidates->map(fn ($items) => $items->keyBy('registration_id'));
        $carried = $papers->map(fn ($paper) => $this->exams->carriedMarks($exam, $paper, $candidates[$paper->id]));
        [$rows, $errors, $seen] = [[], [], []];
        foreach ($lines as $number => $line) {
            $cells = [];
            foreach ($header as $index => $name) if ($name !== '') $cells[$name] = trim((string) ($line[$index] ?? ''));
            if (implode('', $cells) === '') continue;
            $label = 'Row '.($number + 2).': ';
            $student = $this->find($students, $cells, $ids);
            if (is_string($student)) { $errors[] = $label.$student; continue; }
            if (isset($seen[$student->registration_id])) { $errors[] = $label.$student->name.' is in the sheet twice.'; continue; }
            $seen[$student->registration_id] = true;
            foreach ($columns as $name => [$paperId, $part]) {
                $value = $cells[$name] ?? '';
                if ($value === '') continue;
                $candidate = $byRegistration[$paperId][$student->registration_id] ?? null;
                if (! $candidate) { $errors[] = $label.$student->name.' does not take the paper in '.mb_strtoupper($name).'.'; continue; }
                $absent = $part === 'final_marks' && in_array(mb_strtolower($value), ['a', 'ab', 'absent'], true);
                $total = $part === 'final_marks' ? $papers[$paperId]->final_total : $papers[$paperId]->sessional_total;
                if (! $absent && (! preg_match('/^\d{1,4}(\.\d{1,2})?$/', $value) || $value > $total)) { $errors[] = $label."\"{$value}\" in ".mb_strtoupper($name)." is not a mark from 0 to {$total}."; continue; }
                $result = $existing[$paperId][$candidate->id] ?? null;
                $rows[$paperId][$candidate->id] ??= ['sessional_marks' => $result ? $result->sessional_marks : $carried[$paperId][$candidate->id] ?? null, 'final_marks' => $result?->final_marks, 'is_absent' => (bool) $result?->is_absent];
                $rows[$paperId][$candidate->id][$part] = $absent ? null : (float) $value;
                if ($part === 'final_marks') $rows[$paperId][$candidate->id]['is_absent'] = $absent;
            }
        }
        if ($errors) $this->fail($errors);
        if ($rows === []) $this->fail(['The sheet has no marks.']);

        return $rows;
    }

    /** @return array<string, array{0: int, 1: string}> Paper ID and field, keyed by column heading. */
    private function columns(Exam $exam): array
    {
        $names = $this->exams->courseNames($exam);
        $columns = [];
        foreach ($exam->papers as $paper) {
            $code = $names[$paper->course_id]->code;
            if ($paper->sessional_total > 0) $columns["{$code} Sessional"] = [$paper->id, 'sessional_marks'];
            $columns["{$code} Final"] = [$paper->id, 'final_marks'];
        }

        return $columns;
    }

    /** Match by the first identifier in the row. Two students with the same number are refused. */
    private function find(Collection $students, array $cells, array $ids): object|string
    {
        foreach ($ids as $column => $field) {
            $value = mb_strtolower(ltrim($cells[$column] ?? '', "'"));
            if ($value === '') continue;
            $found = $students->filter(fn ($student) => mb_strtolower((string) $student->$field) === $value);

            return match ($found->count()) {
                1 => $found->first(),
                0 => "No student in this exam has the number \"{$cells[$column]}\".",
                default => "More than one student has the number \"{$cells[$column]}\".",
            };
        }

        return 'The student number is missing.';
    }

    /** @return array<int, array<int, ?string>> */
    private function lines(UploadedFile $file): array
    {
        $text = file_get_contents($file->getRealPath());
        if (! mb_check_encoding($text, 'UTF-8') || str_contains($text, "\0")) $this->fail(['Save the sheet as a CSV file in UTF-8 format.']);
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $first = strtok($text, "\n") ?: '';
        $separator = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $text);
        rewind($handle);
        $lines = [];
        while (($line = fgetcsv($handle, null, $separator, '"', '')) !== false) {
            $lines[] = $line;
            if (count($lines) > 5001) $this->fail(['The sheet can have up to 5,000 students.']);
        }
        fclose($handle);

        return $lines;
    }

    /** Keep a spreadsheet from running a cell as a formula. */
    private function safe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }

    /** @param  array<int, string>  $errors */
    private function fail(array $errors): never
    {
        $more = count($errors) - self::MAX_ERRORS;
        throw ValidationException::withMessages(['sheet' => [...array_slice($errors, 0, self::MAX_ERRORS), ...($more > 0 ? ["{$more} more rows have problems. No marks were imported."] : [])]]);
    }
}
