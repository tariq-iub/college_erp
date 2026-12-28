<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\DataLibrary\Contracts\EmployeeDocumentTypes;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\EmployeeDocument;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class EmployeeDocumentController extends Controller
{
    public function __construct(private readonly EmployeeDocumentTypes $types) {}

    public function index(Employee $employee)
    {
        $employee->load(['designation', 'media']);
        $documents = $employee->documents()->get()->keyBy('employee_document_type_id');
        $types = collect($this->types->checklist($documents->keys()->all()));
        $required = $types->where('is_active', true);
        $uploaded = $required->filter(fn ($type) => $documents->has($type->id))->count();

        return view('facultyhr::employees.documents', [
            'employee' => $employee, 'types' => $types, 'documents' => $documents,
            'required' => $required->count(), 'uploaded' => $uploaded,
            'progress' => $required->isEmpty() ? 0 : (int) floor(100 * $uploaded / $required->count()),
        ]);
    }

    public function store(Request $request, Employee $employee, int $type): RedirectResponse
    {
        abort_unless($this->types->isActive($type), 404);
        $file = $request->validate(['document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120']])['document'];

        $disk = Storage::disk('local');
        $path = $file->store('employee-documents', 'local');
        if ($path === false) {
            throw new RuntimeException('The document could not be saved.');
        }

        try {
            $oldPath = DB::transaction(function () use ($employee, $type, $file, $path) {
                Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
                $document = EmployeeDocument::firstOrNew(['employee_id' => $employee->id, 'employee_document_type_id' => $type]);
                $oldPath = $document->path;
                $document->fill(['path' => $path, 'original_name' => $file->getClientOriginalName(), 'mime_type' => $file->getMimeType()])->save();

                return $oldPath;
            });
        } catch (Throwable $exception) {
            $disk->delete($path);
            throw $exception;
        }

        if ($oldPath) {
            $disk->delete($oldPath);
        }

        return back()->with('success', 'Employee document saved.');
    }

    public function show(Request $request, Employee $employee, int $document): StreamedResponse
    {
        $document = $employee->documents()->findOrFail($document);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->path), 404);

        return $disk->response($document->path, $document->original_name, [
            'Content-Type' => $document->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], $request->boolean('download') ? 'attachment' : 'inline');
    }

    public function destroy(Employee $employee, int $document): RedirectResponse
    {
        $path = DB::transaction(function () use ($employee, $document) {
            $document = $employee->documents()->lockForUpdate()->findOrFail($document);
            $document->delete();

            return $document->path;
        });
        Storage::disk('local')->delete($path);

        return back()->with('success', 'Employee document deleted.');
    }
}
