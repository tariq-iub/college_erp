<?php
namespace Modules\Admissions\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Models\StudentDocument;
use Modules\DataLibrary\Models\StudentDocumentType;

class StudentDocumentController extends Controller {
    public function index(Student $student) {
        $documents = StudentDocument::where('student_id', $student->id)->get()->keyBy('student_document_type_id');
        $types = StudentDocumentType::withTrashed()->where(fn ($query) => $query->where(fn ($active) => $active->where('is_active', true)->whereNull('deleted_at'))->orWhereIn('id', $documents->keys()))->orderBy('sort_order')->orderBy('id')->get();
        return view('admissions::students.documents', compact('student', 'types', 'documents'));
    }
    public function store(Request $request, Student $student, StudentDocumentType $type) {
        abort_unless($type->is_active, 404);
        $data = $request->validate(['document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120']]);
        $file = $data['document']; $disk = Storage::disk('local');
        $path = $file->store('student-documents', 'local');
        if ($path === false) throw new \RuntimeException('The document could not be saved.');
        try {
            $oldPath = DB::transaction(function () use ($student, $type, $file, $path) {
                Student::whereKey($student->id)->lockForUpdate()->firstOrFail();
                $document = StudentDocument::firstOrNew(['student_id' => $student->id, 'student_document_type_id' => $type->id]);
                $old = $document->path;
                $document->fill(['path' => $path, 'original_name' => $file->getClientOriginalName(), 'mime_type' => $file->getMimeType()]);
                $document->save(); return $old;
            });
        } catch (\Throwable $e) { $disk->delete($path); throw $e; }
        if ($oldPath && $oldPath !== $path) $disk->delete($oldPath);
        return back()->with('success', 'Student document saved.');
    }
    public function show(Student $student, StudentDocument $document) {
        abort_unless($document->student_id === $student->id, 404);
        abort_unless(Storage::disk('local')->exists($document->path), 404);
        return Storage::disk('local')->response($document->path, $document->original_name, ['Content-Type' => $document->mime_type, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'], 'inline');
    }
}
