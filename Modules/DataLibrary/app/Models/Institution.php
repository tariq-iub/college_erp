<?php
namespace Modules\DataLibrary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasMedia;

class Institution extends Model
{
    use SoftDeletes, HasMedia;
    protected $fillable = ['code', 'name', 'email', 'phone', 'website', 'address', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
