<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * The one check for unpaid fees. Every module that depends on fees being paid uses it,
 * so that the policy and overrides are the same everywhere.
 */
interface FeeClearance
{
    /**
     * Check registrations, keyed by registration ID.
     *
     * "arrears" is the unpaid balance, less unpaid challans that are not yet due. "blocked"
     * is true when there are arrears, the policy is to block, and no override is valid.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, object{balance: int, arrears: int, overridden: bool, blocked: bool}>
     */
    public function check(array $registrationIds): array;
}
