<?php

namespace App\Contracts;

use App\Models\User;

/** Implemented by the module that owns menu access. */
interface HomePage
{
    /** URL of the first page in the user's menu, or null when the user has no pages. */
    public function homeUrl(User $user): ?string;
}
