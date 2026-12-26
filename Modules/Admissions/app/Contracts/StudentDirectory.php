<?php

namespace Modules\Admissions\Contracts;

/** Student identity that Admissions publishes to other modules. */
interface StudentDirectory
{
    /**
     * Names keyed by student ID, including deleted students.
     *
     * @param  array<int, int>  $studentIds
     * @return array<int, object{name: string, father_name: ?string}>
     */
    public function names(array $studentIds): array;
}
