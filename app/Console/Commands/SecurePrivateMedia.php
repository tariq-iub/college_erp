<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

/** Moves files uploaded before private storage existed. Safe to run more than once. */
class SecurePrivateMedia extends Command
{
    protected $signature = 'media:secure {--dry-run : List what would be moved without changing anything}';

    protected $description = 'Move sensitive uploads from public storage to private storage';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $moved = $failed = 0;

        foreach (Media::query()->distinct()->pluck('model_type') as $type) {
            $sample = (new Media)->forceFill(['model_type' => $type]);
            if (! class_exists($sample->ownerClass())) {
                $this->warn("Skipped {$type}: its class no longer exists, so its files were left in public storage.");
                continue;
            }
            if (! $sample->isPrivate()) continue;

            Media::where('model_type', $type)->lazyById()->each(function (Media $media) use ($dryRun, &$moved, &$failed) {
                try {
                    if ($this->secure($media, $dryRun)) $moved++;
                } catch (Throwable $exception) {
                    $failed++;
                    $this->error("Media {$media->id}: {$exception->getMessage()}");
                }
            });
        }

        $this->info(($dryRun ? 'Files to move: ' : 'Files moved: ').$moved.'. Problems: '.$failed.'.');

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function secure(Media $media, bool $dryRun): bool
    {
        $public = Storage::disk(Media::PUBLIC_DISK);
        $private = Storage::disk(Media::PRIVATE_DISK);
        $file = $media->file_name;

        if (! $public->exists($file)) {
            if ($private->exists($file)) {
                if ($media->disk !== Media::PRIVATE_DISK && ! $dryRun) $media->update(['disk' => Media::PRIVATE_DISK, 'file_path' => $file]);
                return false;
            }
            throw new \RuntimeException("the file {$file} is missing.");
        }
        if ($dryRun) return true;

        // Copy, verify, and record the new location before the public copy is removed.
        if (! $private->exists($file)) $private->writeStream($file, $public->readStream($file));
        if ($public->checksum($file, ['checksum_algo' => 'sha256']) !== $private->checksum($file, ['checksum_algo' => 'sha256'])) {
            throw new \RuntimeException("the private copy of {$file} does not match the original. The original was kept.");
        }
        $media->update(['disk' => Media::PRIVATE_DISK, 'file_path' => $file]);

        $shared = Media::where('file_name', $file)->where('disk', Media::PUBLIC_DISK)->exists();
        if ($shared) throw new \RuntimeException("{$file} is also used by another record, so its public copy was kept.");
        $public->delete($file);

        return true;
    }
}
