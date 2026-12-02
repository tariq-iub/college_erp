<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('about-rbac', fn()=> $this->info('Custom User → Role → Menu RBAC foundation.'))->purpose('Describe the RBAC foundation');
Artisan::command('attendance:sync-zkteco', function (\Modules\FacultyHR\Services\ZKTecoSyncService $service) {
    $failed = false;
    foreach (\Modules\FacultyHR\Models\BiometricDevice::where('is_active', true)->where('connection_type', 'tcp_ip')->get() as $device) {
        try { $result = $service->sync($device); $this->info("{$device->name}: {$result['processed']} processed, {$result['unmatched']} unmatched."); }
        catch (\Throwable $e) { report($e); $this->error("{$device->name}: sync failed."); $failed = true; }
    }
    return $failed ? 1 : 0;
})->purpose('Synchronize active network attendance devices');
