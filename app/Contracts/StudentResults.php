<?php

namespace App\Contracts;

use Illuminate\Contracts\View\View;

/** Implemented by the module that publishes exam results. */
interface StudentResults
{
    /** The Results page of the student portal, for the student linked to a user account. */
    public function page(int $userId): View;
}
