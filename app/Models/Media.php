<?php

namespace App\Models;

use App\Contracts\HasPrivateMedia;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Media extends Model
{
    public const PUBLIC_DISK = 'media';
    public const PRIVATE_DISK = 'media_private';

    protected $fillable = ['disk', 'file_name', 'file_path', 'size', 'order_column', 'collection_name'];

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return $this->isPrivate()
            ? $this->ownerClass()::privateMediaUrl($this)
            : $this->storage()->url($this->file_name);
    }

    public function ownerClass(): string
    {
        return Relation::getMorphedModel($this->model_type) ?? (string) $this->model_type;
    }

    /** Private owners always use their authorized route, even before older files have been moved. */
    public function isPrivate(): bool
    {
        return is_a($this->ownerClass(), HasPrivateMedia::class, true);
    }

    public function isPdf(): bool
    {
        return strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function storage(): Filesystem
    {
        return Storage::disk($this->disk ?: self::PUBLIC_DISK);
    }

    public function deleteFile(): void
    {
        $this->storage()->delete($this->file_name);
    }

    /** Stream the file. The caller must authorize access first. */
    public function inlineResponse(): StreamedResponse
    {
        $disk = $this->storage();
        abort_unless($disk->exists($this->file_name), 404);
        $type = $disk->mimeType($this->file_name) ?: 'application/octet-stream';
        $previewable = in_array($type, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true);

        return $disk->response($this->file_name, $this->file_name, [
            'Content-Type' => $type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], $previewable ? 'inline' : 'attachment');
    }
}
