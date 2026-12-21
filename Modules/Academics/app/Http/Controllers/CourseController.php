<?php
namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academics\Http\Requests\SaveCourseRequest;
use Modules\Academics\Models\Course;

class CourseController extends Controller {
    public function index(Request $request) {
        $filters=$request->validate(['search'=>['nullable','string','max:255'],'prerequisite'=>['nullable','integer','min:1'],'status'=>['nullable','in:active,inactive'],'credit_type'=>['nullable','in:lab,theory']]);
        $search=trim($filters['search'] ?? '');
        $courses=Course::with('prerequisite')->when($request->boolean('show_deleted'),fn($q)=>$q->withTrashed())
            ->when($search !== '',fn($q)=>$q->where(fn($q)=>$q->where('course_code','like',"%{$search}%")->orWhere('title','like',"%{$search}%")))
            ->when($filters['prerequisite'] ?? null,fn($q,$v)=>$q->where('prerequisite_course_id',$v))
            ->when($filters['status'] ?? null,fn($q,$v)=>$q->where('is_active',$v === 'active'))
            ->when($filters['credit_type'] ?? null,fn($q,$v)=>$q->where('lab_credits',$v === 'lab' ? '>' : '=',0))
            ->orderBy('course_code')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $prerequisites=Course::withTrashed()->orderBy('course_code')->get(['id','course_code','title']);
        return view('academics::courses.index',compact('courses','prerequisites'));
    }
    private function form(Course $course) { $prerequisites=Course::where('id','!=',$course->id ?? 0)->orderBy('course_code')->get(); return view('academics::courses.form',compact('course','prerequisites')); }
    public function create() { return $this->form(new Course); }
    public function store(SaveCourseRequest $request) { Course::create($request->validated()); return redirect()->route('courses.index')->with('success','Course created.'); }
    public function show(Course $course) { $course->load('prerequisite'); return view('academics::courses.show',compact('course')); }
    public function edit(Course $course) { return $this->form($course); }
    public function update(SaveCourseRequest $request, Course $course) { $course->update($request->validated()); return redirect()->route('courses.index')->with('success','Course updated.'); }
    public function destroy(Course $course) { $course->delete(); return redirect()->route('courses.index')->with('success','Course deleted.'); }
    public function restore(int $id) { Course::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success','Course restored.'); }
}
