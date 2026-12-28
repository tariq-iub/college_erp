<?php

namespace Modules\Library\Contracts;

/** Tells other modules whether students still have library books. */
interface LibraryClearance
{
    /** Whether the library keeps its records here, which is so once the catalog has a copy of any book. */
    public function isInUse(): bool;

    /**
     * Books not returned, keyed by registration ID. Students without any are left out.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, int>
     */
    public function booksOut(array $registrationIds): array;
}
