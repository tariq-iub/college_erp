<?php

namespace Modules\Settings\Contracts;

/** Decides whether a position is close enough to the campus to mark one's own attendance. */
interface AttendanceGeofence
{
    /** True when enforcement is on and the campus coordinates are saved. */
    public function isActive(): bool;

    /**
     * Always allowed while the geofence is not active. Distances are whole meters, rounded up;
     * the distance is null when the campus coordinates are not saved.
     *
     * @return array{allowed: bool, distance_meters: ?int, allowed_radius: int, message: string}
     */
    public function verify(float $latitude, float $longitude): array;
}
