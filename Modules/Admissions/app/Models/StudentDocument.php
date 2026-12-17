<?php
namespace Modules\Admissions\Models;
use Illuminate\Database\Eloquent\Model;
class StudentDocument extends Model {
    protected $fillable = ['student_id', 'student_document_type_id', 'path', 'original_name', 'mime_type'];
    public function documentType() { return $this->belongsTo(\Modules\DataLibrary\Models\StudentDocumentType::class, 'student_document_type_id')->withTrashed(); }
}
