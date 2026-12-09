<?php
namespace Modules\FinanceAccounting\Models;
use Illuminate\Database\Eloquent\Model;
class LedgerAccount extends Model {
    protected $fillable = ['code', 'name', 'type', 'student_registration_id', 'is_system', 'is_active'];
    protected function casts(): array { return ['is_system' => 'boolean', 'is_active' => 'boolean']; }
    public function lines() { return $this->hasMany(JournalLine::class); }
}
