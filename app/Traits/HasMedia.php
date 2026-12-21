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

    public function getFirstMediaUrl(?string $collection = null): string
    {
        return $this->getFirstMedia($collection)?->url ?? '';
    }

    public function getFirstMediaPath(?string $collection = null): string
    {
        $media = $this->getFirstMedia($collection);
        return $media ? Storage::disk('media')->path($media->file_name) : '';
    }

    public function getFirstMedia(?string $collection = null): ?Media
    {
        $collection ??= $this->defaultMediaCollection ?? 'default';
        if (! $this->relationLoaded('media')) $this->load('media');
        return $this->media->firstWhere('collection_name', $collection);
    }

    public function addMedia(UploadedFile $file, ?string $collection = null): Media
    {
        $disk = Storage::disk('media');
        $collection ??= $this->defaultMediaCollection ?? 'default';
        $filename = $file->hashName();
        $size = $file->getSize();
        $file->storeAs('', $filename, 'media');

        try {
            $media = DB::transaction(function () use ($disk, $filename, $size, $collection) {
                $single = in_array($collection, $this->singleMediaCollections ?? [], true);
                $old = collect();
                if ($single) {
                    static::whereKey($this->getKey())->lockForUpdate()->firstOrFail();
                    $old = $this->media()->where('collection_name', $collection)->get();
                }
                $media = $this->media()->create([
                    'file_name' => $filename,
                    'file_path' => $disk->url($filename),
                    'size' => $size,
                    'collection_name' => $collection,
                ]);
                if ($single && $old->isNotEmpty()) {
                    $this->media()->whereIn('id', $old->modelKeys())->delete();
                    $files = $old->pluck('file_name')->all();
                    DB::afterCommit(fn () => $disk->delete($files));
                }
                return $media;
            });
            $this->unsetRelation('media');
            return $media;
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
