<?php
namespace App\Models;

use App\Contracts\HasPrivateMedia;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Modules\Admissions\Models\Student;

class SupportTicket extends Model implements HasPrivateMedia
{
    use HasMedia;

    protected string $defaultMediaCollection = 'attachments';
    protected array $singleMediaCollections = ['attachments'];

    protected $fillable = ['ticket_number', 'student_id', 'user_id', 'category', 'subject', 'description', 'priority', 'status'];

    /** Also serves reply attachments. Portal pages link to the student's own route, staff pages to theirs. */
    public static function privateMediaUrl(Media $media): string
    {
        return route(request()->routeIs('student.*') ? 'student.tickets.attachment' : 'admin.support-tickets.attachment', $media->id);
    }

    /** The ticket that a ticket or reply attachment belongs to, or a 404 for any other media. */
    public static function forAttachment(Media $media): self
    {
        $owner = in_array($media->ownerClass(), [self::class, SupportTicketReply::class], true) ? $media->model : null;
        abort_unless($owner, 404);

        return $owner instanceof SupportTicketReply ? $owner->ticket()->firstOrFail() : $owner;
    }

    public function replies() { return $this->hasMany(SupportTicketReply::class)->oldest(); }
    public function student() { return $this->belongsTo(Student::class)->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
}
