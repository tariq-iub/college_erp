<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** CSV files that spreadsheet programs open correctly and safely. */
class Csv
{
    /** @param  iterable<int, array<int, mixed>>  $rows  The heading row comes first. */
    public static function download(string $name, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            foreach ($rows as $row) fputcsv($output, array_map(self::safe(...), $row), ',', '"', '');
            fclose($output);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Read an uploaded file, or return null when it is not UTF-8 text or has more than $limit rows.
     *
     * @return array<int, array<int, ?string>>|null
     */
    public static function read(UploadedFile $file, int $limit = 5000): ?array
    {
        $text = file_get_contents($file->getRealPath());
        if (! mb_check_encoding($text, 'UTF-8') || str_contains($text, "\0")) return null;
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $first = strtok($text, "\n") ?: '';
        $separator = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $text);
        rewind($handle);
        $rows = [];
        while (($row = fgetcsv($handle, null, $separator, '"', '')) !== false) {
            $rows[] = $row;
            if (count($rows) > $limit) return null;
        }
        fclose($handle);

        return $rows;
    }

    /** Keep a spreadsheet from running text as a formula. Numbers stay numbers. */
    private static function safe(mixed $value): string
    {
        $value = (string) $value;

        return ! is_numeric($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
