<?php
namespace Modules\FinanceAccounting\Observers;

use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;

class StudentLedgerObserver {
    public function created(ProgramEnrollment $registration): void {
        if ($registration->college_roll_number) app(StudentLedgerService::class)->ensureStudentAccount($registration);
    }
}
