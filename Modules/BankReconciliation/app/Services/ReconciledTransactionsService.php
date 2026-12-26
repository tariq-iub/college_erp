<?php

namespace Modules\BankReconciliation\Services;

use Modules\BankReconciliation\Contracts\ReconciledTransactions;
use Modules\BankReconciliation\Models\StatementMatch;

class ReconciledTransactionsService implements ReconciledTransactions
{
    public function includes(string $key): bool
    {
        // A locking read, so that a match saved a moment ago is seen even inside an older transaction.
        return StatementMatch::where('transaction_key', $key)->lockForUpdate()->value('id') !== null;
    }
}
