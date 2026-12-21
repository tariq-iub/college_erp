<?php
namespace Modules\Correspondence\Models;
use Illuminate\Database\Eloquent\Model;
class OfficialLetterLog extends Model {
    protected $guarded = ['id'];
    protected function casts(): array { return ['sent_at' => 'datetime', 'included_attachments' => 'boolean']; }
    public function sender() { return $this->belongsTo(\App\Models\User::class, 'sent_by'); }
}
