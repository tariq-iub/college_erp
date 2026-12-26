<?php

namespace Modules\Admissions\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Contracts\HasPrivateMedia;
use App\Models\Media;
use App\Traits\HasMedia;

class StudentAcademic extends Model implements HasPrivateMedia
{
    use HasFactory, HasMedia;

    protected $table = 'student_academics';

    protected $fillable = [
        'student_id',
        'degree_level',
        'board_university',
        'passing_year',
        'roll_no',
        'total_marks',
        'obtained_marks',
        'percentage',
    ];

    public static function privateMediaUrl(Media $media): string
    {
        return route('students.academics.document', [$media->model_id, $media->id]);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
