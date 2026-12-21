<?php
namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Settings\Services\SettingsService;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value'];
    protected static function booted(): void
    {
        static::saved(fn () => app(SettingsService::class)->forget());
        static::deleted(fn () => app(SettingsService::class)->forget());
    }
}
