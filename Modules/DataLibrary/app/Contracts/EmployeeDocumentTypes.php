<?php

namespace Modules\DataLibrary\Contracts;

/** Employee document types that Data Library publishes to FacultyHR. */
interface EmployeeDocumentTypes
{
    /**
     * Active types in their saved order, plus the given types even when inactive or deleted.
     *
     * @param  array<int, int>  $includeIds
     * @return array<int, object{id: int, title: string, is_active: bool}>
     */
    public function checklist(array $includeIds = []): array;

    /** Whether new files can be uploaded for a type. */
    public function isActive(int $id): bool;
}
