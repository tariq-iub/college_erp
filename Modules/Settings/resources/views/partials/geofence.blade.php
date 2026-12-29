<div class="card-header border-top"><h5 class="mb-0">Campus Location &amp; Attendance Geofencing</h5></div>
<div class="card-body"><div class="row g-3">
    @foreach(['latitude' => ['Latitude', 90, '31.5203700'], 'longitude' => ['Longitude', 180, '74.3587490']] as $field => [$label, $limit, $example])
        <div class="col-md-4"><label for="institution-{{ $field }}" class="form-label">{{ $label }}</label><input type="number" step="0.0000001" min="-{{ $limit }}" max="{{ $limit }}" id="institution-{{ $field }}" name="{{ $field }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $institution?->$field) }}" placeholder="{{ $example }}">@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    @endforeach
    <div class="col-md-4"><label for="attendance_radius_meters" class="form-label">Allowed Attendance Radius (in Meters) <span class="text-danger">*</span></label><input type="number" min="5" max="5000" step="1" id="attendance_radius_meters" name="attendance_radius_meters" class="form-control @error('attendance_radius_meters') is-invalid @enderror" value="{{ old('attendance_radius_meters', $institution?->attendance_radius_meters ?? 15) }}" aria-describedby="attendance-radius-help" required>@error('attendance_radius_meters')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-12"><div class="form-text mt-0" id="attendance-radius-help">Users must be within this distance of the campus coordinates to Check-In/Check-Out. Recommended: 15–50m depending on indoor GPS accuracy.</div></div>
    <div class="col-12 d-flex flex-wrap align-items-center gap-3">
        <button type="button" class="btn btn-outline-primary" id="use-current-location"><i class="ti ti-current-location me-1" aria-hidden="true"></i>Use Current Location</button>
        <div class="small" id="current-location-status" role="status"></div>
    </div>
    <div class="col-12">
        <input type="hidden" name="enforce_attendance_geofence" value="0">
        <div class="form-check form-switch"><input type="checkbox" role="switch" class="form-check-input @error('enforce_attendance_geofence') is-invalid @enderror" id="enforce_attendance_geofence" name="enforce_attendance_geofence" value="1" aria-describedby="enforce-geofence-help" @checked(old('enforce_attendance_geofence', $institution?->enforce_attendance_geofence ?? true))><label class="form-check-label" for="enforce_attendance_geofence">Enforce Attendance Geofencing</label></div>
        <div class="form-text" id="enforce-geofence-help">Applies to self Check-In/Check-Out once both coordinates are saved. Biometric devices and log imports are not affected.</div>
        @error('enforce_attendance_geofence')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
</div></div>
@push('scripts')
<script src="{{ asset('assets/js/geolocation.js') }}?v=1"></script>
<script>
document.getElementById('use-current-location').addEventListener('click', async ({ currentTarget: button }) => {
    const status = document.getElementById('current-location-status');
    const say = (text, tone) => { status.textContent = text; status.className = `small ${tone}`; };
    button.disabled = true;
    say('Finding your location...', 'text-secondary');
    try {
        const { latitude, longitude, accuracy } = await window.erpLocate('set the campus coordinates');
        document.getElementById('institution-latitude').value = latitude.toFixed(7);
        document.getElementById('institution-longitude').value = longitude.toFixed(7);
        say(`Location filled in, accurate to about ${Math.ceil(accuracy)}m. Save Institution to apply it.`, 'text-success');
    } catch (error) {
        say(error.message, 'text-danger');
    } finally {
        button.disabled = false;
    }
});
</script>
@endpush
