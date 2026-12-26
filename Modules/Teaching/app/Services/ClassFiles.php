<?php

namespace Modules\Teaching\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Private files of classes. They are only served as downloads, by routes that check access. */
class ClassFiles
{
    public const TYPES = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'jpg', 'jpeg', 'png', 'zip'];

    /** The largest accepted upload in megabytes, which the server may limit further. */
    public static function maxMegabytes(): int
    {
        return max(1, min(20, intdiv(UploadedFile::getMaxFilesize(), 1024 * 1024)));
    }

    /** @return array<int, string> */
    public static function rules(): array
    {
        return ['nullable', 'file', 'mimes:'.implode(',', self::TYPES), 'max:'.self::maxMegabytes() * 1024];
    }

    public static function hint(): string
    {
        return 'PDF, Word, PowerPoint, Excel, text, image, or ZIP, up to '.self::maxMegabytes().' MB.';
    }

    /**
     * Store a file and run the change that records it. The file is removed if the change fails.
     *
     * @template T
     * @param  callable(array{file_path?: string, file_name?: string}): T  $change
     * @return T
     */
    public function store(?UploadedFile $file, callable $change): mixed
    {
        if (! $file) return $change([]);
        $path = $file->store('teaching', 'local');
        try {
            return $change(['file_path' => $path, 'file_name' => Str::limit(basename($file->getClientOriginalName()), 200, '')]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
    }

    /** Remove a file once the current transaction is saved. */
    public function deleteLater(?string $path): void
    {
        if ($path) DB::afterCommit(fn () => Storage::disk('local')->delete($path));
    }

    public function download(?string $path, ?string $name): StreamedResponse
    {
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, $name, ['X-Content-Type-Options' => 'nosniff']);
    }
}
