<?php
namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    private function owned(Request $request) { return SupportTicket::where('student_id',$request->user()->student->id)->where('user_id',$request->user()->id); }
    public function index(Request $request) {
        $data=$request->validate(['search'=>'nullable|string|max:255','status'=>'nullable|in:open,in_progress,resolved,closed']);
        $tickets=$this->owned($request)->with('media')->when($data['search'] ?? null,fn($q,$v)=>$q->where(fn($q)=>$q->where('ticket_number','like','%'.trim($v).'%')->orWhere('subject','like','%'.trim($v).'%')))
            ->when($data['status'] ?? null,fn($q,$v)=>$q->where('status',$v))->latest()->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('student-portal.tickets.index',compact('tickets'));
    }
    public function create() { return view('student-portal.tickets.create'); }
    public function store(Request $request) {
        $data=$request->validate([
            'category'=>'required|in:Finance / Fee,Academics,Admissions,IT / Portal,Other',
            'subject'=>'required|string|max:255',
            'description'=>'required|string|max:10000',
            'priority'=>'required|in:low,medium,high',
            'attachment'=>'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'attachment.mimes'=>'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'attachment.max'=>'File size must not exceed 2 MB.',
            'attachment.file'=>'The attachment must be a valid file.',
            'attachment.uploaded'=>'The attachment could not be uploaded. Please try again.',
        ]);
        $attachment=$data['attachment'] ?? null;
        if ($attachment && $attachment->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['attachment'=>'File size must not exceed 2 MB.']);
        }
        unset($data['attachment']);
        $ticket=DB::transaction(function () use($request,$data,$attachment) {
            $year=(int)now()->format('Y'); DB::table('support_ticket_sequences')->insertOrIgnore(['year'=>$year,'last_number'=>0]);
            $sequence=DB::table('support_ticket_sequences')->where('year',$year)->lockForUpdate()->first(); $next=$sequence->last_number+1;
            while ($next <= 9999 && SupportTicket::where('ticket_number',sprintf('TKT-%d%04d',$year,$next))->exists()) $next++;
            abort_if($next>9999,422,'Ticket number sequence exhausted for this year.');
            DB::table('support_ticket_sequences')->where('year',$year)->update(['last_number'=>$next]);
            $ticket=SupportTicket::create($data+['ticket_number'=>sprintf('TKT-%d%04d',$year,$next),'student_id'=>$request->user()->student->id,'user_id'=>$request->user()->id,'status'=>'open']);
            if ($attachment) $ticket->addMedia($attachment, 'attachments');
            return $ticket;
        });
        return redirect()->route('student.tickets.show',$ticket)->with('success','Support ticket created.');
    }
    private function ticket(Request $request, int $id) { $ticket=SupportTicket::findOrFail($id); abort_unless($this->owned($request)->whereKey($id)->exists(),403); return $ticket; }
    public function show(Request $request, int $ticket) { $ticket=$this->ticket($request,$ticket)->load(['replies.user','replies.media','media']); return view('student-portal.tickets.show',compact('ticket')); }
    public function attachment(Request $request, Media $media) {
        $this->ticket($request, SupportTicket::forAttachment($media)->id);
        return $media->inlineResponse();
    }
    public function reply(Request $request, int $ticket) {
        $ticket=$this->ticket($request,$ticket); abort_if(in_array($ticket->status,['closed','resolved'],true),422,'This ticket is closed.');
        $data=$request->validate([
            'message'=>'required|string|max:10000',
            'attachment'=>'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'message.required'=>'Reply message is required.',
            'attachment.mimes'=>'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'attachment.max'=>'File size must not exceed 2 MB.',
            'attachment.file'=>'The attachment must be a valid file.',
            'attachment.uploaded'=>'The attachment could not be uploaded. Please try again.',
        ]);
        $attachment=$data['attachment'] ?? null;
        if ($attachment && $attachment->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['attachment'=>'File size must not exceed 2 MB.']);
        }
        DB::transaction(function () use ($request, $ticket, $data, $attachment) {
            $reply=$ticket->replies()->create(['user_id'=>$request->user()->id,'message'=>$data['message']]);
            if ($attachment) $reply->addMedia($attachment, 'attachments');
        });
        return back()->with('success','Reply added.');
    }
}
