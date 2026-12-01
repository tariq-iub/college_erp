<?php

namespace Modules\Academics\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\Program;
use Modules\DataLibrary\Models\University;

class SessionProgram extends Model
{
    use HasFactory;
    use HasMedia;
    use SoftDeletes;

    protected $fillable = [
        'academic_session_id',
        'program_id',
        'university_id',
        'allowed_seats',
        'remarks',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allowed_seats' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(CatalogProgram::class, 'program_id')->withTrashed();
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class)->withTrashed();
    }
}
