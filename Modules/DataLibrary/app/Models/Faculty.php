<?php
namespace Modules\DataLibrary\Models;
use Illuminate\Database\Eloquent\Model;
class Faculty extends Model { use \Illuminate\Database\Eloquent\SoftDeletes; protected $fillable = ['name']; }
