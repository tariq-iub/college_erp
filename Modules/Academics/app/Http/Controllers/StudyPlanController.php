<?php
namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\{AcademicSession, CatalogProgram, Course, SessionProgram, SessionProgramCourse};
use Modules\Academics\Services\StudyPlanService;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Throwable;

class StudyPlanController extends Controller {
    public function index(Request $request) {
        $data=$request->validate(['search'=>['nullable','string','max:255'],'session_id'=>['nullable','integer','min:1'],'program_id'=>['nullable','integer','min:1']]);
        $search=trim($data['search'] ?? '');
        $plans=SessionProgram::with(['academicSession'=>fn($q)=>$q->withTrashed(),'program','university'])->withCount('sessionProgramCourses')->withSum('courses as total_credits','credit_hours')
            ->when($search !== '',fn($q)=>$q->where(fn($q)=>$q->whereHas('program',fn($p)=>$p->where('title','like',"%{$search}%")->orWhere('code','like',"%{$search}%"))->orWhereHas('academicSession',fn($s)=>$s->withTrashed()->where('name','like',"%{$search}%"))))
            ->when($data['session_id'] ?? null,fn($q,$v)=>$q->where('academic_session_id',$v))->when($data['program_id'] ?? null,fn($q,$v)=>$q->where('program_id',$v))
            ->orderByDesc('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $sessions=AcademicSession::withTrashed()->orderBy('name')->get(['id','name']); $programs=CatalogProgram::withTrashed()->orderBy('title')->get(['id','title']);
        return view('academics::study-plans.index',compact('plans','sessions','programs'));
    }
    public function show(SessionProgram $sessionProgram, RegistrationFinance $registrations) {
        $sessionProgram->load(['planLockedBy','program','academicSession'=>fn($q)=>$q->withTrashed(),'university']);
        $semesterCount=max($sessionProgram->semesterCount(),(int)$sessionProgram->sessionProgramCourses()->max('semester_number'));
        $state=$this->state($sessionProgram);
        $cloneSources = $sessionProgram->isPlanLocked() ? collect() : SessionProgram::whereKeyNot($sessionProgram->id)->has('sessionProgramCourses')
            ->with(['program', 'university', 'academicSession' => fn ($query) => $query->withTrashed()])->withCount('sessionProgramCourses')->latest('id')->get()
            ->sortByDesc(fn ($plan) => $plan->program_id === $sessionProgram->program_id)->values();
        $hasRegistrations = $registrations->hasRegistrations([$sessionProgram->id]);
        return view('academics::study-plans.show',compact('sessionProgram','semesterCount','state','cloneSources','hasRegistrations'));
    }
    public function clonePlan(Request $request, SessionProgram $sessionProgram, StudyPlanService $plans) {
        $data = $request->validate(['source_id' => ['required', 'integer'], 'with_outlines' => ['nullable', 'boolean']]);
        $result = $plans->clone((int) $data['source_id'], $sessionProgram->id, $request->boolean('with_outlines'));
        $message = $result['copied'].' '.Str::plural('course', $result['copied']).' copied.';
        if ($result['existing']) $message .= " {$result['existing']} already in this plan.";
        if ($result['unavailable']) $message .= " {$result['unavailable']} left out because the course is inactive or deleted.";
        return back()->with('success', $message);
    }
    public function lock(Request $request, SessionProgram $sessionProgram, StudyPlanService $plans) { $plans->lock($sessionProgram->id, $request->user()->id); return back()->with('success', 'Study plan locked.'); }
    public function unlock(SessionProgram $sessionProgram, StudyPlanService $plans) { $plans->unlock($sessionProgram->id); return back()->with('success', 'Study plan unlocked.'); }
    public function current(SessionProgram $sessionProgram) { return response()->json($this->state($sessionProgram)); }
    private function state(SessionProgram $plan): array {
        $mapped=$plan->sessionProgramCourses()->with('course')->get();
        $available=Course::where('is_active',true)->whereNotIn('id',$mapped->pluck('course_id'))->orderBy('course_code')->get();
        $format=fn($course)=>['id'=>$course->id,'code'=>$course->course_code,'title'=>$course->title,'theory'=>$course->theory_credits,'lab'=>$course->lab_credits,'credits'=>$course->credit_hours,'formatted'=>$course->formatted_credits,'deleted'=>$course->trashed()];
        return ['locked'=>SessionProgram::whereKey($plan->id)->whereNotNull('plan_locked_at')->exists(),'available'=>$available->map($format)->values()->all(),'mapped'=>$mapped->map(fn($item)=>['id'=>$item->id,'course'=>$format($item->course),'semester'=>$item->semester_number,'category'=>$item->course_category,'mandatory'=>$item->is_mandatory,'remarks'=>$item->remarks,'outline_name'=>$item->outline_attachment_original_name,'outline_url'=>$item->outline_url,'outline_is_image'=>$item->outline_is_image,'download_url'=>$item->outline_attachment ? route('study-plans.outlines.download',[$plan,$item]) : null])->values()->all()];
    }
    private function locked(SessionProgram $plan): SessionProgram { return SessionProgram::whereKey($plan->id)->lockForUpdate()->firstOrFail(); }
    private function editable(SessionProgram $plan): SessionProgram { $plan=$this->locked($plan); app(StudyPlanService::class)->ensureUnlocked($plan); return $plan; }
    private function mapping(SessionProgram $plan, int $id): SessionProgramCourse { return $plan->sessionProgramCourses()->whereKey($id)->lockForUpdate()->firstOrFail(); }
    private function semesterLimit(SessionProgram $plan): int { $plan->loadMissing('program'); return max($plan->semesterCount(),(int)$plan->sessionProgramCourses()->max('semester_number')); }
    public function store(Request $request, SessionProgram $sessionProgram) {
        $data=$request->validate(['course_id'=>['required','integer',Rule::exists('courses','id')->where('is_active',true)->whereNull('deleted_at')],'semester_number'=>['required','integer','min:1','max:255']]);
        DB::transaction(function () use($sessionProgram,$data) { $plan=$this->editable($sessionProgram); if ($data['semester_number'] > $this->semesterLimit($plan)) throw ValidationException::withMessages(['semester_number'=>'Select a semester in this study plan.']); if ($plan->sessionProgramCourses()->where('course_id',$data['course_id'])->exists()) throw ValidationException::withMessages(['course_id'=>'This course is already assigned.']); $plan->sessionProgramCourses()->create(['course_id'=>$data['course_id'],'semester_number'=>$data['semester_number'],'course_category'=>'core','is_mandatory'=>true,'sort_order'=>(int)$plan->sessionProgramCourses()->where('semester_number',$data['semester_number'])->max('sort_order')+1]); });
        return response()->json($this->state($sessionProgram));
    }
    public function update(Request $request, SessionProgram $sessionProgram, int $mapping) {
        $data=$request->validate(['course_category'=>['required','in:core,general,elective,supporting'],'is_mandatory'=>['required','boolean'],'remarks'=>['nullable','string','max:5000']]);
        DB::transaction(function() use($sessionProgram,$mapping,$data) { $plan=$this->editable($sessionProgram); $this->mapping($plan,$mapping)->update($data); });
        return response()->json($this->state($sessionProgram));
    }
    public function reorder(Request $request, SessionProgram $sessionProgram) {
        $data=$request->validate(['items'=>['present','array'],'items.*.id'=>['required','integer','distinct'],'items.*.semester'=>['required','integer','min:1','max:255']]);
        DB::transaction(function() use($sessionProgram,$data) { $plan=$this->editable($sessionProgram); $items=$plan->sessionProgramCourses()->lockForUpdate()->get()->keyBy('id'); $requested=collect($data['items'])->pluck('id')->map(fn($id)=>(int)$id)->sort()->values()->all(); $actual=$items->keys()->map(fn($id)=>(int)$id)->sort()->values()->all(); if ($requested !== $actual) throw ValidationException::withMessages(['items'=>'The study plan changed. Reload and try again.']); $limit=$this->semesterLimit($plan); $orders=[]; foreach ($data['items'] as $row) { $semester=(int)$row['semester']; if ($semester>$limit) throw ValidationException::withMessages(['items'=>'Select a semester in this study plan.']); $orders[$semester]=($orders[$semester] ?? 0)+1; $items[$row['id']]->update(['semester_number'=>$semester,'sort_order'=>$orders[$semester]]); } });
        return response()->json($this->state($sessionProgram));
    }
    public function destroy(SessionProgram $sessionProgram, int $mapping) {
        $path=DB::transaction(function() use($sessionProgram,$mapping) { $plan=$this->editable($sessionProgram); $item=$this->mapping($plan,$mapping); $path=$item->outline_attachment; $item->delete(); return $path; });
        if ($path) Storage::disk('local')->delete($path);
        return response()->json($this->state($sessionProgram));
    }
    public function upload(Request $request, SessionProgram $sessionProgram, int $mapping) {
        $request->validate(['outline'=>['required','file','max:10240','mimes:pdf,jpg,jpeg,png,webp','mimetypes:application/pdf,image/jpeg,image/png,image/webp']]);
        $file=$request->file('outline'); $path=$file->store('study-plan-outlines','local');
        if (! $path) throw new \RuntimeException('The outline could not be stored.');
        try { $old=DB::transaction(function() use($sessionProgram,$mapping,$file,$path) { $plan=$this->locked($sessionProgram); $item=$this->mapping($plan,$mapping); $old=$item->outline_attachment; $name=preg_replace('/[\x00-\x1F\x7F]/u','',str_replace('\\','/', $file->getClientOriginalName())); $item->update(['outline_attachment'=>$path,'outline_attachment_original_name'=>mb_substr(basename($name),0,255)]); return $old; }); } catch (Throwable $e) { Storage::disk('local')->delete($path); throw $e; }
        if ($old) Storage::disk('local')->delete($old);
        return response()->json($this->state($sessionProgram));
    }
    public function removeOutline(SessionProgram $sessionProgram, int $mapping) {
        $path=DB::transaction(function() use($sessionProgram,$mapping) { $plan=$this->locked($sessionProgram); $item=$this->mapping($plan,$mapping); $path=$item->outline_attachment; $item->update(['outline_attachment'=>null,'outline_attachment_original_name'=>null]); return $path; });
        if ($path) Storage::disk('local')->delete($path);
        return response()->json($this->state($sessionProgram));
    }
    private function outline(SessionProgram $plan, int $mapping): SessionProgramCourse { $item=$plan->sessionProgramCourses()->whereKey($mapping)->firstOrFail(); abort_unless($item->outline_attachment && Storage::disk('local')->exists($item->outline_attachment),404); return $item; }
    public function preview(SessionProgram $sessionProgram, int $mapping) { $item=$this->outline($sessionProgram,$mapping); return response()->file(Storage::disk('local')->path($item->outline_attachment), ['X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'; sandbox"]); }
    public function download(SessionProgram $sessionProgram, int $mapping) { $item=$this->outline($sessionProgram,$mapping); return Storage::disk('local')->download($item->outline_attachment,$item->outline_attachment_original_name, ['X-Content-Type-Options'=>'nosniff']); }
}
