<?php
namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Model;

class SessionProgramCourse extends Model {
    protected $fillable = ['session_program_id','course_id','semester_number','course_category','is_mandatory','sort_order','outline_attachment','outline_attachment_original_name','remarks'];
    protected function casts(): array { return ['semester_number'=>'integer','sort_order'=>'integer','is_mandatory'=>'boolean']; }
    public function sessionProgram() { return $this->belongsTo(SessionProgram::class)->withTrashed(); }
    public function course() { return $this->belongsTo(Course::class)->withTrashed(); }
    public function getOutlineUrlAttribute(): ?string { return $this->outline_attachment ? route('study-plans.outlines.show', [$this->session_program_id,$this->id]) : null; }
    public function getOutlineIsImageAttribute(): bool { return in_array(strtolower(pathinfo($this->outline_attachment ?? '', PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp'], true); }
    protected static function booted(): void { static::deleted(function (self $item) { if ($item->outline_attachment) { $path=$item->outline_attachment; \Illuminate\Support\Facades\DB::afterCommit(fn()=>\Illuminate\Support\Facades\Storage::disk('local')->delete($path)); } }); }
}
