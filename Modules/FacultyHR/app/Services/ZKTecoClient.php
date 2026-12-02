<?php

namespace Modules\FacultyHR\Services;

use Modules\FacultyHR\Models\BiometricDevice;
use ZkTeco\TCP\Device;

class ZKTecoClient
{
    public function readAttendance(BiometricDevice $device): array
    {
        $client = new Device(host: $device->ip_address, port: $device->port);
        $client->connect();
        try { return $client->attendance()->all(); } finally { $client->disconnect(); }
    }
}
