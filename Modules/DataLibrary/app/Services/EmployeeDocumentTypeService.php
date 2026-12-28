<?php

namespace Modules\DataLibrary\Services;

use Modules\DataLibrary\Contracts\EmployeeDocumentTypes;
use Modules\DataLibrary\Models\EmployeeDocumentType;

class EmployeeDocumentTypeService implements EmployeeDocumentTypes
{
    public function checklist(array $includeIds = []): array
    {
        return EmployeeDocumentType::withTrashed()
            ->where(fn ($query) => $query->where(fn ($active) => $active->where('is_active', true)->whereNull('deleted_at'))->orWhereIn('id', $includeIds))
            ->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (EmployeeDocumentType $type) => (object) ['id' => $type->id, 'title' => $type->title, 'is_active' => $type->is_active && ! $type->trashed()])
            ->all();
    }

    public function isActive(int $id): bool
    {
        return EmployeeDocumentType::whereKey($id)->where('is_active', true)->exists();
    }
}
