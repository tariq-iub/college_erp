{{-- Purple branding panel shared by the forgot-password and reset-password pages. --}}
<section class="auth-intro" aria-labelledby="auth-intro-title">
    <div class="auth-brand">
        @include('partials.auth-lockup')
    </div>
    <div>
        <h1 id="auth-intro-title">College Administration</h1>
        <p>{{ setting('tagline') ?: 'Access your institution’s academic and administrative tools from one workspace.' }}</p>
    </div>
    <div class="auth-security-note align-self-center justify-content-center text-center">
        <span>{{ setting('footer_text', 'Developed by Vision Technologies') }}</span>
    </div>
</section>
