<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    protected $fillable = ['employee_id', 'employee_document_type_id', 'path', 'original_name', 'mime_type'];

    protected function casts(): array
    {
        return ['employee_id' => 'integer', 'employee_document_type_id' => 'integer'];
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }
}
