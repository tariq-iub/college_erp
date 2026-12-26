<?php
namespace App\Http\Controllers\StudentPortal;

use App\Contracts\CurrentSemesters;
use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\SessionProgramCourse;
use Modules\FinanceAccounting\Http\Controllers\FeeChallanController;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalLine;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class PortalController extends Controller
{
    private function student(Request $request) { return $request->user()->student()->with('media')->firstOrFail(); }
    private function registrations($student) { return ProgramEnrollment::where('student_id', $student->id); }
    private function registration($student) {
        return $this->registrations($student)->with(['sessionProgram.program','sessionProgram.academicSession','sessionProgram.university'])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")->orderByDesc('id')->first();
    }
    private function lines($student) {
        return JournalLine::whereHas('account', fn($q) => $q->whereIn('student_registration_id', $this->registrations($student)->select('id')))
            ->whereHas('entry', fn($q) => $q->whereNotNull('posted_at'));
    }
    private function summary($student): array {
        $totals = $this->lines($student)->selectRaw('COALESCE(SUM(debit),0) AS billed, COALESCE(SUM(credit),0) AS credited')->first();
        return ['billed' => (int)$totals->billed, 'credited' => (int)$totals->credited, 'balance' => (int)$totals->billed - (int)$totals->credited];
    }
    private function challanQuery($student) { return FeeChallan::whereHas('enrollment', fn($q) => $q->where('student_id', $student->id)); }
    public function dashboard(Request $request) {
        $student=$this->student($request); $registration=$this->registration($student); $summary=$this->summary($student);
        $unpaidQuery=$this->challanQuery($student)->whereIn('status',['unpaid','partial']);
        $unpaidCount=(clone $unpaidQuery)->count(); $latestChallan=(clone $unpaidQuery)->latest('id')->first(); $unpaid=$unpaidQuery->orderBy('due_date')->limit(5)->get();
        $recent=$this->lines($student)->with('entry')->latest('id')->limit(5)->get();
        $tickets=SupportTicket::where('student_id',$student->id)->where('user_id',$request->user()->id)->latest()->limit(5)->get();
        $openTickets=SupportTicket::where('student_id',$student->id)->where('user_id',$request->user()->id)->whereIn('status',['open','in_progress'])->count();
        $courses=$registration?->sessionProgram?->sessionProgramCourses()->with('course')->get() ?? collect();
        $semester=$registration ? app(CurrentSemesters::class)->current([$registration->id])[$registration->id] ?? null : null;
        $unreadAnnouncements=app(\App\Services\AnnouncementService::class)->unreadFor($student)
            ->with('media')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderByDesc('id')
            ->get();
        return view('student-portal.dashboard', compact('student','registration','summary','unpaid','unpaidCount','latestChallan','recent','tickets','openTickets','courses','unreadAnnouncements','semester'));
    }
    public function ledger(Request $request) {
        $student=$this->student($request); $summary=$this->summary($student);
        $lines=$this->lines($student)->with('entry')->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('student-portal.ledger',compact('summary','lines'));
    }
    public function challans(Request $request) {
        $data=$request->validate(['search'=>'nullable|string|max:255','status'=>'nullable|in:unpaid,partial,paid,cancelled']);
        $student=$this->student($request); $challans=$this->challanQuery($student)
            ->when($data['search'] ?? null,fn($q,$v)=>$q->where('challan_no','like','%'.trim($v).'%'))
            ->when($data['status'] ?? null,fn($q,$v)=>$q->where('status',$v))->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('student-portal.challans',compact('challans'));
    }
    private function ownedChallan(Request $request, FeeChallan $challan): void {
        abort_unless($this->challanQuery($this->student($request))->whereKey($challan->id)->exists(),403);
    }
    public function print(Request $request, FeeChallan $challan, FeeChallanController $controller) { $this->ownedChallan($request,$challan); return $controller->print($request,$challan); }
    public function download(Request $request, FeeChallan $challan, FeeChallanController $controller) { $this->ownedChallan($request,$challan); return $controller->downloadPdf($request,$challan); }
    public function studyPlan(Request $request) {
        $student=$this->student($request); $registration=$this->registration($student);
        $courses=$registration?->sessionProgram?->sessionProgramCourses()->with('course')->get()->groupBy('semester_number') ?? collect();
        return view('student-portal.study-plan',compact('registration','courses'));
    }
    private function ownedOutline(Request $request, SessionProgramCourse $mapping) {
        $student=$this->student($request);
        abort_unless($this->registrations($student)->where('session_program_id',$mapping->session_program_id)->exists(),403);
        abort_unless($mapping->outline_attachment && Storage::disk('local')->exists($mapping->outline_attachment),404);
        return $mapping;
    }
    public function outline(Request $request, SessionProgramCourse $mapping) {
        $mapping=$this->ownedOutline($request,$mapping);
        return response()->file(Storage::disk('local')->path($mapping->outline_attachment),['X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'; sandbox"]);
    }
    public function outlineDownload(Request $request, SessionProgramCourse $mapping) {
        $mapping=$this->ownedOutline($request,$mapping);
        return Storage::disk('local')->download($mapping->outline_attachment,$mapping->outline_attachment_original_name,['X-Content-Type-Options'=>'nosniff']);
    }
    public function results(Request $request) { $registration=$this->registration($this->student($request)); return view('student-portal.results',compact('registration')); }
}
