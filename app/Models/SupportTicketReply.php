<?php
namespace App\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class SupportTicketReply extends Model
{
    use HasMedia;

    protected string $defaultMediaCollection = 'attachments';
    protected array $singleMediaCollections = ['attachments'];

    protected $fillable = ['support_ticket_id', 'user_id', 'message'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function ticket() { return $this->belongsTo(SupportTicket::class, 'support_ticket_id'); }
}
