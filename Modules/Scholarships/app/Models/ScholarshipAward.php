<?php

namespace Modules\Scholarships\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScholarshipAward extends Model
{
    protected $fillable = ['type_id', 'registration_id', 'kind', 'value', 'from_semester', 'to_semester', 'note', 'status', 'stop_reason', 'created_by'];

    protected function casts(): array
    {
        return ['value' => 'integer', 'registration_id' => 'integer', 'from_semester' => 'integer', 'to_semester' => 'integer'];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ScholarshipType::class, 'type_id');
    }

    public function postings(): HasMany
    {
        return $this->hasMany(ScholarshipPosting::class, 'award_id');
    }

    public function covers(int $semester): bool
    {
        return $semester >= $this->from_semester && ($this->to_semester === null || $semester <= $this->to_semester);
    }

    /** The scholarship for a semester bill, never more than what is left of it. */
    public function amountFor(int $bill, int $discounted): int
    {
        return min($bill - $discounted, $this->kind === 'percent' ? (int) round($bill * $this->value / 100) : $this->value);
    }

    public function semesters(): string
    {
        return $this->to_semester === null ? "From Semester {$this->from_semester}" : ($this->to_semester === $this->from_semester ? "Semester {$this->from_semester}" : "Semesters {$this->from_semester} to {$this->to_semester}");
    }
}
