<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\FacultyHR\Models\Employee;
use Throwable;

/** Saves the employee picture on its own, separately from the employee form. */
class EmployeePhotoController extends Controller
{
    public function store(Request $request, Employee $employee): JsonResponse
    {
        $photo = $request->validate(['photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']])['photo'];
        $this->replace($employee, $photo);

        return response()->json(['message' => 'Employee picture updated successfully.', 'photo_url' => $employee->photo_url]);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        $this->replace($employee);

        return response()->json(['message' => 'Employee picture removed successfully.', 'photo_url' => null]);
    }

    private function replace(Employee $employee, ?UploadedFile $photo = null): void
    {
        $stored = null;

        try {
            $oldFiles = DB::transaction(function () use ($employee, $photo, &$stored) {
                Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
                $old = $employee->media()->get();
                if ($photo) {
                    $stored = $employee->addMedia($photo)->file_name;
                }
                $employee->media()->whereKey($old->modelKeys())->delete();

                return $old;
            });
        } catch (Throwable $exception) {
            if ($stored) {
                Storage::disk(Media::PUBLIC_DISK)->delete($stored);
            }
            throw $exception;
        }

        $employee->unsetRelation('media');
        // The new picture is already saved, so a leftover old file must not fail the request.
        $oldFiles->each(fn (Media $media) => rescue(fn () => $media->deleteFile()));
    }
}
