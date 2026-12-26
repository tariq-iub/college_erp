<?php

namespace App\Traits;

use App\Contracts\HasPrivateMedia;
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
        return $media ? $media->storage()->path($media->file_name) : '';
    }

    public function getFirstMedia(?string $collection = null): ?Media
    {
        $collection ??= $this->defaultMediaCollection ?? 'default';
        if (! $this->relationLoaded('media')) $this->load('media');
        return $this->media->firstWhere('collection_name', $collection);
    }

    public function addMedia(UploadedFile $file, ?string $collection = null): Media
    {
        $private = $this instanceof HasPrivateMedia;
        $diskName = $private ? Media::PRIVATE_DISK : Media::PUBLIC_DISK;
        $disk = Storage::disk($diskName);
        $collection ??= $this->defaultMediaCollection ?? 'default';
        $filename = $file->hashName();
        $size = $file->getSize();
        $file->storeAs('', $filename, $diskName);

        try {
            $media = DB::transaction(function () use ($disk, $private, $diskName, $filename, $size, $collection) {
                $single = in_array($collection, $this->singleMediaCollections ?? [], true);
                $old = collect();
                if ($single) {
                    static::whereKey($this->getKey())->lockForUpdate()->firstOrFail();
                    $old = $this->media()->where('collection_name', $collection)->get();
                }
                $media = $this->media()->create([
                    ...($private ? ['disk' => $diskName] : []),
                    'file_name' => $filename,
                    'file_path' => $private ? $filename : $disk->url($filename),
                    'size' => $size,
                    'collection_name' => $collection,
                ]);
                if ($single && $old->isNotEmpty()) {
                    $this->media()->whereIn('id', $old->modelKeys())->delete();
                    DB::afterCommit(fn () => $old->each->deleteFile());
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
        if ($media->storage()->exists($media->file_name)) {
            $media->deleteFile();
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
