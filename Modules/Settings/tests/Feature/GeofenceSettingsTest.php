<?php

namespace Modules\Settings\Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\DataLibrary\Models\Institution;
use Modules\IdentityAccess\Models\Role;
use Modules\Settings\Contracts\AttendanceGeofence;
use Modules\Settings\Services\SettingsService;
use Tests\TestCase;

class GeofenceSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
    }

    private function save(array $data)
    {
        return $this->put(route('admin.settings.institution'), $data + ['name' => 'College', 'attendance_radius_meters' => 15, 'enforce_attendance_geofence' => 1]);
    }

    public function test_campus_location_is_saved_and_applies_immediately(): void
    {
        $this->assertFalse(app(AttendanceGeofence::class)->isActive());
        $this->save(['latitude' => '31.5203700', 'longitude' => '74.3587490', 'attendance_radius_meters' => 25])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('institutions', ['latitude' => 31.52037, 'longitude' => 74.358749, 'attendance_radius_meters' => 25, 'enforce_attendance_geofence' => 1]);
        $this->assertTrue(app(AttendanceGeofence::class)->isActive());
        $this->get(route('admin.settings.index'))->assertOk()->assertSee('Use Current Location')->assertSee('31.5203700')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');

        $this->save(['latitude' => '31.5203700', 'longitude' => '74.3587490', 'enforce_attendance_geofence' => 0])->assertSessionHasNoErrors();
        $this->assertFalse(app(AttendanceGeofence::class)->isActive());
        $this->assertSame('31.5203700', Institution::first()->latitude);
    }

    public function test_campus_location_is_validated(): void
    {
        $this->save(['latitude' => '31.5'])->assertSessionHasErrors('longitude');
        $this->save(['longitude' => '74.3'])->assertSessionHasErrors('latitude');
        $this->save(['latitude' => '91', 'longitude' => '181'])->assertSessionHasErrors(['latitude', 'longitude']);
        foreach ([4, 5001, '', 'near'] as $radius) $this->save(['attendance_radius_meters' => $radius])->assertSessionHasErrors('attendance_radius_meters');
        $this->save(['latitude' => '', 'longitude' => ''])->assertSessionHasNoErrors();
    }

    public function test_distance_uses_the_haversine_formula_and_the_boundary_is_inclusive(): void
    {
        $institution = Institution::create(['name' => 'College', 'is_active' => true, 'latitude' => 0, 'longitude' => 0, 'attendance_radius_meters' => 12]);
        $geofence = app(AttendanceGeofence::class);
        app(SettingsService::class)->forget();
        // One degree of longitude on the equator is 111,194.93 m.
        $this->assertSame(111195, $geofence->verify(0, 1)['distance_meters']);
        $this->assertSame(['allowed' => true, 'distance_meters' => 0, 'allowed_radius' => 12, 'message' => ''], $geofence->verify(0, 0));
        $this->assertTrue($geofence->verify(0.0001, 0)['allowed']); // 11.1 m
        $this->assertFalse($geofence->verify(0.00011, 0)['allowed']); // 12.2 m
        $this->assertSame(13, $geofence->verify(0.00011, 0)['distance_meters']);

        $institution->update(['latitude' => null, 'longitude' => null]);
        app(SettingsService::class)->forget();
        $this->assertSame(['allowed' => true, 'distance_meters' => null, 'allowed_radius' => 12, 'message' => ''], $geofence->verify(50, 50));
    }

    public function test_institution_settings_keep_working_before_the_migration_runs(): void
    {
        Schema::table('institutions', fn ($table) => $table->dropColumn(['latitude', 'longitude', 'attendance_radius_meters', 'enforce_attendance_geofence']));
        $this->get(route('admin.settings.index'))->assertOk()->assertDontSee('Use Current Location');
        $this->save(['latitude' => 1, 'longitude' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('institutions', ['name' => 'College']);
        $this->assertFalse(app(AttendanceGeofence::class)->isActive());
    }
}
