<?php
namespace Modules\DataLibrary\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\DataLibrary\Models\StudentDocumentType;

class StudentDocumentTypeController extends Controller {
    public function index(Request $request) {
        $search = trim((string) $request->input('search', ''));
        $items = StudentDocumentType::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))->orderBy('title')->paginate(20)->withQueryString();
        return view('data-library::student-document-types.index', compact('items'));
    }
    public function create() { return view('data-library::student-document-types.form', ['item' => new StudentDocumentType]); }
    public function store(Request $request) { StudentDocumentType::create($this->validated($request)); return redirect()->route('student-document-types.index')->with('success', 'Student document created.'); }
    public function edit(StudentDocumentType $studentDocumentType) { return view('data-library::student-document-types.form', ['item' => $studentDocumentType]); }
    public function update(Request $request, StudentDocumentType $studentDocumentType) { $studentDocumentType->update($this->validated($request, $studentDocumentType->id)); return redirect()->route('student-document-types.index')->with('success', 'Student document updated.'); }
    public function destroy(StudentDocumentType $studentDocumentType) { $studentDocumentType->delete(); return redirect()->route('student-document-types.index')->with('success', 'Student document deleted.'); }
    public function restore(int $id) { StudentDocumentType::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Student document restored.'); }
    private function validated(Request $request, ?int $id = null): array { return $request->validate(['title' => ['required', 'string', 'max:255', Rule::unique('student_document_types')->ignore($id)], 'is_active' => ['required', 'boolean']]); }
}
