<?php
namespace Modules\DataLibrary\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class StudentDocumentType extends Model {
    use SoftDeletes;
    protected $fillable = ['title', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
}
