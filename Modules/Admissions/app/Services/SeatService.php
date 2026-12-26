<?php

namespace Modules\Admissions\Services;

use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;

class SeatService
{
    public function __construct(private ProgramCatalog $catalog, private RegistrationFinance $finance) {}

    /**
     * Check for a free seat, keeping the program locked until the transaction ends.
     *
     * Lock before the first plain read of the transaction: MySQL would otherwise count
     * seats from an older snapshot.
     */
    public function take(int $sessionProgramId): void
    {
        $limit = $this->catalog->lockSeatLimit($sessionProgramId);
        if ($limit !== null && $this->finance->occupiedSeats([$sessionProgramId])[$sessionProgramId] >= $limit) {
            throw ValidationException::withMessages(['session_program_id' => "All {$limit} seats in this program are filled. Increase its allowed seats or choose another program."]);
        }
    }
}
