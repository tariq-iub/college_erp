<?php
namespace Modules\DataLibrary\Models;
use Illuminate\Database\Eloquent\Model;
class ProgramLevel extends Model { use \Illuminate\Database\Eloquent\SoftDeletes; protected $fillable = ['name', 'bootstrap_class']; }
