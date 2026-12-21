<?php
namespace Modules\DataLibrary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasMedia;

class Institution extends Model
{
    use SoftDeletes, HasMedia { HasMedia::addMedia as private storeMedia; }
    protected string $defaultMediaCollection = 'logo';
    protected array $singleMediaCollections = ['logo'];
    protected $fillable = ['code', 'name', 'email', 'phone', 'website', 'address', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function addMedia(\Illuminate\Http\UploadedFile $file, ?string $collection = null): \App\Models\Media
    {
        if (($collection ?? 'logo') === 'logo') app(\Modules\Settings\Services\InstitutionLogoService::class)->validate($file);
        return $this->storeMedia($file, $collection);
    }
}
