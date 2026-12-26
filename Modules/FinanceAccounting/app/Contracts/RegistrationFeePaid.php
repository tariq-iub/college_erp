<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * Dispatched when a challan of a registration is marked as paid.
 *
 * Listeners run inside the payment transaction: an exception cancels the payment.
 */
final class RegistrationFeePaid
{
    public function __construct(
        public readonly int $registrationId,
        public readonly string $challanNumber,
    ) {}
}
