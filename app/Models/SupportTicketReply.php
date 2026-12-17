<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicketReply extends Model
{
    protected $fillable = ['support_ticket_id', 'user_id', 'message'];
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
