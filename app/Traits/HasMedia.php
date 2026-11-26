<?php

namespace App\Traits;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Throwable;

trait HasMedia
{
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }

    public function getFirstMediaUrl(): string
    {
        return $this->media->first()?->url ?? '';
    }

    public function addMedia(UploadedFile $file): Media
    {
        $disk = Storage::disk('media');
        $filename = $file->hashName();
        $size = $file->getSize();
        $file->storeAs('', $filename, 'media');

        try {
            return $this->media()->create([
                'file_name' => $filename,
                'file_path' => $disk->url($filename),
                'size' => $size,
            ]);
        } catch (Throwable $exception) {
            $disk->delete($filename);
            throw $exception;
        }
    }

    public function deleteMedia(int $mediaId): ?bool
    {
        $media = $this->media()->findOrFail($mediaId);
        $disk = Storage::disk('media');
        if ($disk->exists($media->file_name)) {
            $disk->delete($media->file_name);
        }

        return $media->delete();
    }

    public function reorderMedia(array $orderedIds): void
    {
        if (count($orderedIds) !== count(array_unique($orderedIds))) {
            throw new InvalidArgumentException('Media IDs must be unique.');
        }

        DB::transaction(function () use ($orderedIds) {
            $media = $this->media()->whereIn('id', $orderedIds)->lockForUpdate()->get()->keyBy('id');
            if ($media->count() !== count($orderedIds)) {
                throw new InvalidArgumentException('Every media ID must belong to this model.');
            }

            foreach (array_values($orderedIds) as $index => $id) {
                $media[$id]->update(['order_column' => $index]);
            }
        });
    }
}
