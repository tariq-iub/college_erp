<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMaterial extends Model
{
    protected $fillable = ['class_id', 'title', 'description', 'link', 'file_path', 'file_name', 'created_by'];
}
