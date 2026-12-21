<?php
namespace Modules\DataLibrary\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\DataLibrary\Models\StudentDocumentType;

class StudentDocumentTypeController extends Controller {
    public function index(Request $request) {
        $search = trim((string) $request->input('search', ''));
        $items = StudentDocumentType::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))->orderBy('sort_order')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $canReorder = $search === '' && ! $request->boolean('show_deleted');
        return view('data-library::student-document-types.index', compact('items', 'canReorder'));
    }
    public function create() { return view('data-library::student-document-types.form', ['item' => new StudentDocumentType(['sort_order' => (int) StudentDocumentType::withTrashed()->max('sort_order') + 1])]); }
    public function store(Request $request) { $data = $this->validated($request); $data['sort_order'] ??= (int) StudentDocumentType::withTrashed()->max('sort_order') + 1; StudentDocumentType::create($data); return redirect()->route('student-document-types.index')->with('success', 'Student document created.'); }
    public function edit(StudentDocumentType $studentDocumentType) { return view('data-library::student-document-types.form', ['item' => $studentDocumentType]); }
    public function update(Request $request, StudentDocumentType $studentDocumentType) { $studentDocumentType->update($this->validated($request, $studentDocumentType->id)); return redirect()->route('student-document-types.index')->with('success', 'Student document updated.'); }
    public function destroy(StudentDocumentType $studentDocumentType) { $studentDocumentType->delete(); return redirect()->route('student-document-types.index')->with('success', 'Student document deleted.'); }
    public function restore(int $id) { StudentDocumentType::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Student document restored.'); }
    public function reorder(Request $request) {
        $perPage = (int) setting('rows_per_page', 15);
        $data = $request->validate(['page' => ['required', 'integer', 'min:1'], 'ids' => ['required', 'array', 'min:1', 'max:'.$perPage], 'ids.*' => ['required', 'integer', 'distinct'], 'expected_ids' => ['required', 'array', 'min:1', 'max:'.$perPage], 'expected_ids.*' => ['required', 'integer', 'distinct']]);
        $result = DB::transaction(function () use ($data, $perPage) {
            $all = StudentDocumentType::query()->orderBy('sort_order')->orderBy('id')->lockForUpdate()->get(['id', 'sort_order']);
            $offset = ((int) $data['page'] - 1) * $perPage;
            $current = $all->slice($offset, $perPage)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
            $expected = array_map('intval', $data['expected_ids']); $ids = array_map('intval', $data['ids']);
            $sortedCurrent = $current; $sortedIds = $ids; sort($sortedCurrent); sort($sortedIds);
            if ($current !== $expected || $sortedCurrent !== $sortedIds) throw ValidationException::withMessages(['ids' => 'The list changed. Refresh the page and try again.']);
            $ordered = $all->pluck('id')->map(fn ($id) => (int) $id)->all(); array_splice($ordered, $offset, count($current), $ids);
            foreach ($ordered as $index => $id) StudentDocumentType::whereKey($id)->update(['sort_order' => $index + 1]);
            return collect($ids)->mapWithKeys(fn ($id, $index) => [$id => $offset + $index + 1])->all();
        });
        return response()->json(['orders' => $result]);
    }
    private function validated(Request $request, ?int $id = null): array { return $request->validate(['title' => ['required', 'string', 'max:255', Rule::unique('student_document_types')->ignore($id)], 'is_active' => ['required', 'boolean'], 'sort_order' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295']]); }
}
