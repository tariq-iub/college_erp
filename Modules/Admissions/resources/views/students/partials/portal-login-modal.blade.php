<div class="modal fade" id="student-portal-login-{{ $student->id }}" tabindex="-1" aria-labelledby="portal-login-title-{{ $student->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('students.portal-login.store', $student) }}" class="modal-content">
            @csrf
            <input type="hidden" name="_portal_student" value="{{ $student->id }}">
            <div class="modal-header"><h2 class="modal-title fs-17" id="portal-login-title-{{ $student->id }}">Create Login</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <p class="mb-1 fw-semibold">{{ trim($student->first_name.' '.$student->last_name) }}</p>
                <p class="text-secondary">Login email: {{ $student->email ?: 'Add a student email first.' }}</p>
                @if ((string) old('_portal_student') === (string) $student->id && $errors->has('password'))<div class="alert alert-danger" role="alert">{{ $errors->first('password') }}</div>@endif
                <label for="portal-password-{{ $student->id }}" class="form-label">Initial Password</label><input id="portal-password-{{ $student->id }}" name="password" type="password" class="form-control" autocomplete="new-password" required>
                <label for="portal-password-confirmation-{{ $student->id }}" class="form-label mt-3">Confirm Password</label><input id="portal-password-confirmation-{{ $student->id }}" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="modal-footer d-flex gap-2"><button type="submit" class="btn btn-primary">Create Login</button><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button></div>
        </form>
    </div>
</div>
