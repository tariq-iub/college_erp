<?php

namespace Modules\Settings\Services;

use Modules\Settings\Contracts\AttendanceGeofence;

class AttendanceGeofenceService implements AttendanceGeofence
{
    private const EARTH_RADIUS_METERS = 6371000;
    private const DEFAULT_RADIUS_METERS = 15;

    public function __construct(private SettingsService $settings) {}

    public function isActive(): bool
    {
        return (bool) $this->settings->institution()?->enforce_attendance_geofence && $this->campus() !== null;
    }

    public function verify(float $latitude, float $longitude): array
    {
        $campus = $this->campus();
        $radius = (int) ($this->settings->institution()?->attendance_radius_meters ?? self::DEFAULT_RADIUS_METERS);
        // Rounding up means the distance shown to a rejected user is always above the radius.
        $distance = $campus ? (int) ceil($this->distance($latitude, $longitude, ...$campus)) : null;
        $allowed = ! $this->isActive() || $distance <= $radius;

        return [
            'allowed' => $allowed,
            'distance_meters' => $distance,
            'allowed_radius' => $radius,
            'message' => $allowed ? '' : "Attendance denied: You are currently {$distance}m away from {$this->settings->businessName()}. Self Check-In/Check-Out is only allowed within {$radius}m of campus.",
        ];
    }

    /** @return array{float, float}|null */
    private function campus(): ?array
    {
        $institution = $this->settings->institution();
        if ($institution?->latitude === null || $institution->longitude === null) return null;

        return [(float) $institution->latitude, (float) $institution->longitude];
    }

    /** Great-circle distance in meters (haversine). */
    private function distance(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $a = sin(deg2rad($toLat - $fromLat) / 2) ** 2
            + cos(deg2rad($fromLat)) * cos(deg2rad($toLat)) * sin(deg2rad($toLng - $fromLng) / 2) ** 2;

        return 2 * self::EARTH_RADIUS_METERS * asin(min(1, sqrt($a)));
    }
}
