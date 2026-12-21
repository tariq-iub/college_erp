<?php
namespace Modules\Correspondence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficialLetter extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];
    protected function casts(): array { return ['letter_date' => 'date', 'last_sent_at' => 'datetime']; }
    public function creator() { return $this->belongsTo(\App\Models\User::class, 'created_by'); }
    public function updater() { return $this->belongsTo(\App\Models\User::class, 'updated_by'); }
    public function logs() { return $this->hasMany(OfficialLetterLog::class)->latest('id'); }
    public function attachments() { return $this->hasMany(OfficialLetterAttachment::class); }
    public function enclosures() { return $this->hasMany(OfficialLetterAttachment::class)->where('kind', 'enclosure'); }
    public function attachedLetter() { return $this->hasOne(OfficialLetterAttachment::class)->where('kind', 'attached_letter'); }
}
