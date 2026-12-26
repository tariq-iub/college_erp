<?php

namespace Modules\Examinations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** How a university turns marks into grades. */
class GradeScheme extends Model
{
    public const REPEAT_RULES = ['best' => 'Best Attempt Counts', 'latest' => 'Latest Attempt Counts'];

    protected $fillable = ['name', 'final_pass_percentage', 'max_supply_courses', 'repeat_rule'];

    protected function casts(): array
    {
        return ['final_pass_percentage' => 'float', 'max_supply_courses' => 'integer'];
    }

    /** Highest grade first. */
    public function bands(): HasMany
    {
        return $this->hasMany(GradeBand::class)->orderByDesc('min_percentage');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    /** The grade for a course. A student who misses or fails the final exam gets the lowest grade. */
    public function grade(float $percentage, float $finalPercentage, bool $absent): GradeBand
    {
        $failed = $absent || ($this->final_pass_percentage !== null && $finalPercentage < $this->final_pass_percentage);

        return $failed ? $this->bands->last() : $this->bands->first(fn (GradeBand $band) => $percentage >= $band->min_percentage);
    }
}
