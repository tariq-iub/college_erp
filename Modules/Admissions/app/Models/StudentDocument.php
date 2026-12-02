<?php
namespace Modules\Admissions\Models;
use Illuminate\Database\Eloquent\Model;
class StudentDocument extends Model {
    protected $fillable = ['student_id', 'student_document_type_id', 'path', 'original_name', 'mime_type'];
}
