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
     * Session names keyed by ID, including deleted sessions.
     *
     * @param  array<int, int>  $sessionIds
     * @return array<int, string>
     */
    public function sessionNames(array $sessionIds): array;
}
