{{-- CampusOne logo with the institution name beneath it. Used by the sign-in and forgot-password pages. --}}
<a href="{{ route('login') }}" @class(['auth-lockup d-inline-flex align-items-center', 'has-institution' => filled($institutionName ?? null)])>
    <x-brand-logo variant="mark" />
    <span class="auth-lockup-text d-flex flex-column">
        <x-brand-logo variant="wordmark" label="CampusOne" />
        @if (filled($institutionName ?? null))
            <span class="auth-lockup-name fw-normal">{{ $institutionName }}</span>
        @endif
    </span>
</a>
