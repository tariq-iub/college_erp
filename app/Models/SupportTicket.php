<?php
namespace App\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Modules\Admissions\Models\Student;

class SupportTicket extends Model
{
    use HasMedia;

    protected string $defaultMediaCollection = 'attachments';
    protected array $singleMediaCollections = ['attachments'];

    protected $fillable = ['ticket_number', 'student_id', 'user_id', 'category', 'subject', 'description', 'priority', 'status'];

    public function replies() { return $this->hasMany(SupportTicketReply::class)->oldest(); }
    public function student() { return $this->belongsTo(Student::class)->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
}
