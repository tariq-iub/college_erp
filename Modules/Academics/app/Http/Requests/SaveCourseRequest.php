<?php
namespace Modules\Academics\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Academics\Models\Course;

class SaveCourseRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $course = $this->route('course');
        return [
            'course_code'=>['required','string','max:255',Rule::unique('courses','course_code')->ignore($course?->id)],
            'title'=>['required','string','max:255'], 'theory_credits'=>['required','integer','min:0','max:255'], 'lab_credits'=>['required','integer','min:0','max:255'],
            'contact_hours_theory'=>['nullable','integer','min:0','max:255'], 'contact_hours_lab'=>['nullable','integer','min:0','max:255'],
            'description'=>['nullable','string'], 'course_objectives'=>['nullable','string'], 'prerequisite_course_id'=>['nullable','integer',Rule::exists('courses','id')->whereNull('deleted_at')], 'is_active'=>['required','boolean'],
        ];
    }
    public function withValidator($validator): void {
        $validator->after(function ($validator) {
            if ((int) $this->input('theory_credits') + (int) $this->input('lab_credits') > 255) $validator->errors()->add('theory_credits','Total credits must not exceed 255.');
            $course = $this->route('course'); $next = $this->input('prerequisite_course_id'); $seen = [];
            $links = $course && $next ? Course::withTrashed()->pluck('prerequisite_course_id','id') : collect();
            while ($course && $next && ! isset($seen[$next])) {
                if ((int) $next === $course->id) { $validator->errors()->add('prerequisite_course_id','A course cannot be its own prerequisite, directly or indirectly.'); break; }
                $seen[$next] = true; $next = $links->get($next);
            }
        });
    }
}
