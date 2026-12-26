<?php

namespace Modules\Admissions\Listeners;

use Modules\Admissions\Services\AdmissionService;
use Modules\FinanceAccounting\Contracts\RegistrationFeePaid;

class ConfirmPaidAdmission
{
    public function __construct(private AdmissionService $admissions) {}

    public function handle(RegistrationFeePaid $payment): void
    {
        $this->admissions->confirmPaid($payment->registrationId, $payment->challanNumber);
    }
}
