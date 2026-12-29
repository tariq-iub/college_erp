<?php

namespace App\Services\Dashboards;

final class AccountsOfficerDashboardService extends DashboardService
{
    public const VIEW = 'accounts-officer';

    protected const ACTIONS = [
        'finance.ledgers.index' => 'Student Ledgers & Challan Generation', 'challans.index' => 'Challan Directory',
        'academics.fee-heads.index' => 'Fee Heads', 'finance.banks.index' => 'Banks',
    ];

    protected function data(): array
    {
        $ledger = $this->can('finance.ledgers.index');
        $challans = $this->can('challans.index');

        $since = $this->analytics->session()['from'];
        $data = $ledger || $challans ? $this->read('FinanceAccounting', 'accounts', compact('ledger', 'challans', 'since')) : [];
        if ($ledger) {
            $data['revenue'] = $this->analytics->revenue();
        }

        return $data + $this->board($this->officeCalendar());
    }
}
