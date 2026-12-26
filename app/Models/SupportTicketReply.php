<?php
namespace App\Models;

use App\Contracts\HasPrivateMedia;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class SupportTicketReply extends Model implements HasPrivateMedia
{
    use HasMedia;

    protected string $defaultMediaCollection = 'attachments';
    protected array $singleMediaCollections = ['attachments'];

    protected $fillable = ['support_ticket_id', 'user_id', 'message'];

    public static function privateMediaUrl(Media $media): string { return SupportTicket::privateMediaUrl($media); }

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function ticket() { return $this->belongsTo(SupportTicket::class, 'support_ticket_id'); }
}
