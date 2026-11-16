<?php

namespace Modules\Academics\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionProgram extends Model
{
    use HasFactory;
    use HasMedia;

    protected $fillable = [
        'academic_session_id',
        'program_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class)->withTrashed();
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(CatalogProgram::class, 'program_id');
    }
}
