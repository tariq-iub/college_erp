@php($isSubmitted = (string) old('_login_employee') === (string) $employee->id)
<div class="modal fade" id="employee-login-{{ $employee->id }}" tabindex="-1" aria-labelledby="employee-login-title-{{ $employee->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('facultyhr.login.store', $employee) }}" class="modal-content">
            @csrf
            <input type="hidden" name="_login_employee" value="{{ $employee->id }}">
            <div class="modal-header"><h2 class="modal-title fs-17" id="employee-login-title-{{ $employee->id }}">Create Login</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <p class="mb-1 fw-semibold">{{ $employee->name }}</p>
                <p class="text-secondary mb-1">Login email: {{ $employee->email ?: 'Add an employee email first.' }}</p>
                <p class="text-secondary">Phone: {{ $employee->phone ?: '—' }} <span aria-hidden="true">·</span> CNIC: {{ $employee->cnic ?: '—' }}</p>
                @if ($isSubmitted && $errors->hasAny(['email', 'role', 'password']))<div class="alert alert-danger" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                <label for="login-role-{{ $employee->id }}" class="form-label">Role</label>
                <select id="login-role-{{ $employee->id }}" name="role" class="form-select mb-3" required>
                    @forelse ($loginRoles as $slug => $name)
                        <option value="{{ $slug }}" @selected($isSubmitted && old('role') === $slug)>{{ $name }}</option>
                    @empty
                        <option value="">No active Employee or Teacher role</option>
                    @endforelse
                </select>
                <label for="login-password-{{ $employee->id }}" class="form-label">Initial Password</label><input id="login-password-{{ $employee->id }}" name="password" type="password" class="form-control" autocomplete="new-password" required>
                <label for="login-password-confirmation-{{ $employee->id }}" class="form-label mt-3">Confirm Password</label><input id="login-password-confirmation-{{ $employee->id }}" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="modal-footer d-flex gap-2"><button type="submit" class="btn btn-primary">Create Login</button><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button></div>
        </form>
    </div>
</div>
