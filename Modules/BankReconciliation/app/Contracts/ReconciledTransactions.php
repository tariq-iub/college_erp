<?php

namespace Modules\BankReconciliation\Contracts;

/** Lets Finance check for a bank statement match before it cancels a payment. */
interface ReconciledTransactions
{
    /** @param  string  $key  A transaction key published by Finance. */
    public function includes(string $key): bool;
}
