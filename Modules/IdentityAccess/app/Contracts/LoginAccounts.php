<?php

namespace Modules\IdentityAccess\Contracts;

/** Lets other modules create sign-in accounts for the people they manage. */
interface LoginAccounts
{
    /**
     * Names of the active roles among the given slugs, keyed by slug in the order given.
     *
     * @param  array<int, string>  $slugs
     * @return array<string, string>
     */
    public function roleOptions(array $slugs): array;

    /** Whether any account uses this email address, including deleted accounts. */
    public function emailInUse(string $email): bool;

    /**
     * Create an active account with one role and return its user ID.
     *
     * @throws \Illuminate\Validation\ValidationException when the email is in use or the role cannot be assigned
     */
    public function create(string $name, string $email, string $password, string $role): int;
}
