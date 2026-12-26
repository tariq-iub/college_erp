<?php

namespace Modules\Alerts\Models;

use Illuminate\Database\Eloquent\Model;

class AlertTemplate extends Model
{
    public const KINDS = ['fee_dues' => 'Fee Dues', 'attendance' => 'Attendance Shortage', 'results' => 'Results'];

    private const COMMON = ['name', 'father_name', 'roll_number', 'program', 'institution'];

    private const OWN = ['fee_dues' => ['amount'], 'attendance' => ['courses', 'limit'], 'results' => ['exam']];

    protected $fillable = ['kind', 'body', 'whatsapp_template'];

    /** @return array<int, string> Placeholders allowed in this template. */
    public function allowed(): array
    {
        return [...self::COMMON, ...self::OWN[$this->kind]];
    }

    /** @return array<int, string> Placeholders in the wording, in order of first use. */
    public static function placeholders(string $body): array
    {
        preg_match_all('/\{\{\s*([a-z_]+)\s*\}\}/', $body, $matches);

        return array_values(array_unique($matches[1]));
    }

    /** Replaced in one pass, so that braces in a student's details are never treated as a placeholder. */
    public function render(array $values): string
    {
        return preg_replace_callback('/\{\{\s*([a-z_]+)\s*\}\}/', fn ($match) => (string) ($values[$match[1]] ?? ''), $this->body);
    }

    /** Values numbered in order of first use, as an approved WhatsApp template takes them. */
    public function variables(array $values): array
    {
        $result = [];
        foreach (self::placeholders($this->body) as $index => $name) $result[(string) ($index + 1)] = trim((string) ($values[$name] ?? '')) ?: '-';

        return $result;
    }
}
