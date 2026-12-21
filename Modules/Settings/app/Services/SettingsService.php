<?php
namespace Modules\Settings\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Modules\DataLibrary\Models\Institution;
use Modules\Settings\Models\Setting;

class SettingsService
{
    private ?array $values = null;
    private ?Institution $currentInstitution = null;
    private bool $institutionLoaded = false;

    public function get(string $key, mixed $default = null): mixed
    {
        if ($this->values === null) {
            $this->values = Schema::hasTable('settings') ? Cache::rememberForever('college.settings', fn () => Setting::query()->pluck('value', 'key')->all()) : [];
        }
        return $this->values[$key] ?? $default;
    }

    public function institution(): ?Institution
    {
        if (! $this->institutionLoaded) {
            $this->currentInstitution = Institution::with('media')->orderByDesc('is_active')->orderBy('id')->first();
            $this->institutionLoaded = true;
        }
        return $this->currentInstitution;
    }

    public function logoUrl(): string
    {
        return $this->institution()?->getFirstMediaUrl('logo') ?: asset('assets/img/logo.png');
    }

    public function logoDataUri(): ?string
    {
        $media = $this->institution()?->getFirstMedia('logo');
        if (! $media || ! \Illuminate\Support\Facades\Storage::disk('media')->exists($media->file_name)) return null;
        $bytes = \Illuminate\Support\Facades\Storage::disk('media')->get($media->file_name);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        if ($mime === 'image/svg+xml') return 'data:image/svg+xml;base64,'.base64_encode($bytes);
        $info = @getimagesizefromstring($bytes);
        if ($info && $info['mime'] === 'image/webp' && function_exists('imagecreatefromstring') && ($image = @imagecreatefromstring($bytes))) {
            ob_start(); imagepng($image); $bytes = ob_get_clean(); imagedestroy($image); $info = @getimagesizefromstring($bytes);
        }
        return $info && in_array($info['mime'], ['image/png', 'image/jpeg', 'image/gif'], true) ? 'data:'.$info['mime'].';base64,'.base64_encode($bytes) : null;
    }

    public function businessName(): string
    {
        return $this->get('business_name') ?: ($this->institution()?->name ?: config('app.name'));
    }

    public function forget(): void { $this->values = null; $this->currentInstitution = null; $this->institutionLoaded = false; Cache::forget('college.settings'); }
}
