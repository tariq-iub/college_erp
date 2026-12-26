<?php

namespace Modules\Academics\Contracts;

use Illuminate\Support\Collection;

/**
 * Program and session facts that Academics publishes to other modules.
 *
 * Other modules depend on this interface, never on Academics models or tables.
 */
interface ProgramCatalog
{
    /**
     * Active catalog programs offered in an active session. A program offered
     * by several universities is listed once.
     *
     * @return Collection<int, object{id: int, code: ?string, title: string}>
     */
    public function programsForSession(int $sessionId): Collection;

    /**
     * Program codes, or titles where no code is set, keyed by catalog program ID.
     * Includes deleted programs so that historical records stay readable.
     *
     * @param  array<int, int>  $programIds
     * @return array<int, string>
     */
    public function programLabels(array $programIds): array;

    /**
     * Every program offering, including deleted ones, keyed by session program ID. Only an
     * offering that is_open accepts new admissions.
     *
     * @return Collection<int, object{id: int, program_id: int, program: string, session_id: int, session: string, university: ?string, allowed_seats: int, fee_template_id: ?int, is_open: bool}>
     */
    public function offerings(): Collection;

    /** The number of semesters in an offering. */
    public function semesterCount(int $sessionProgramId): int;

    /**
     * Lock an offering and return its seat limit, or null when none is set.
     *
     * Call this first in the transaction that adds a registration, so that two
     * registrations cannot both take the last seat.
     */
    public function lockSeatLimit(int $sessionProgramId): ?int;

    /**
     * Session names keyed by ID, including deleted sessions.
     *
     * @param  array<int, int>  $sessionIds
     * @return array<int, string>
     */
    public function sessionNames(array $sessionIds): array;
}
