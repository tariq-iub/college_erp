<?php
namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model {
    use SoftDeletes;
    protected $attributes = ['theory_credits'=>3, 'lab_credits'=>0, 'is_active'=>true];
    protected $fillable = ['course_code','title','theory_credits','lab_credits','contact_hours_theory','contact_hours_lab','description','course_objectives','prerequisite_course_id','is_active'];
    protected function casts(): array { return ['theory_credits'=>'integer','lab_credits'=>'integer','credit_hours'=>'integer','contact_hours_theory'=>'integer','contact_hours_lab'=>'integer','is_active'=>'boolean']; }
    protected static function booted(): void { static::saving(function (self $course) { $theory = (int) $course->theory_credits; $lab = (int) $course->lab_credits; $sum = $theory + $lab; if ($sum > 255 || $theory < 0 || $lab < 0) throw \Illuminate\Validation\ValidationException::withMessages(['theory_credits'=>'Total credits must not exceed 255.']); $course->credit_hours = $sum; }); }
    public function prerequisite() { return $this->belongsTo(self::class, 'prerequisite_course_id')->withTrashed(); }
    public function sessionProgramCourses() { return $this->hasMany(SessionProgramCourse::class); }
    public function sessionPrograms() { return $this->belongsToMany(SessionProgram::class, 'session_program_courses')->withPivot(['semester_number','course_category','is_mandatory','sort_order'])->withTimestamps(); }
    public function getFormattedCreditsAttribute(): string { return $this->credit_hours.' ('.$this->theory_credits.'+'.$this->lab_credits.')'; }
}
