<?php

namespace Modules\AffiliationPrograms\Models;

use App\Models\SessionProgram;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'affiliation_programs';
    protected $fillable = ['affiliation_id', 'code', 'name', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function sessionPrograms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SessionProgram::class);
    }

    public function academicSessions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(AcademicSession::class, 'session_programs')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function affiliation()
    {
        return $this->belongsTo(Affiliation::class);
    }

    public function versions()
    {
        return $this->hasMany(TemplateVersion::class, 'affiliation_program_id');
    }
}
