<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = ['ticket_number', 'student_id', 'user_id', 'category', 'subject', 'description', 'priority', 'status'];
    public function replies() { return $this->hasMany(SupportTicketReply::class)->oldest(); }
}
