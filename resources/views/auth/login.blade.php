@extends('layouts.public-login')

@section('title', 'Sign In')

@section('login-form')
<section class="auth-card" aria-label="Library sign in">
    <aside class="auth-visual">
        @if(file_exists(public_path('images/school-building.jpg')))
            <img
                src="{{ asset('images/school-building.jpg') }}"
                alt=""
                class="auth-school-image"
            >
        @endif

        <div class="auth-visual-overlay" aria-hidden="true"></div>

        <div class="auth-visual-content">
            <span class="auth-visual-label">LIBRARY MANAGEMENT SYSTEM</span>

            <h1>Your library,<br>connected.</h1>

            <p>
                Discover knowledge, manage library resources,
                and support a better learning experience.
            </p>

            <div class="auth-school-caption">
                Upper Bicutan National High School
            </div>
        </div>
    </aside>

    <div class="auth-form-panel">
        <div class="auth-form-content">
            <span class="auth-eyebrow">AUTHORIZED ACCESS</span>

            <h2>Welcome back!</h2>

            <p class="auth-description">
                Sign in to access your library account.
            </p>

            @if(!empty($rateLimitMessage))
                <div class="auth-alert auth-alert-error" role="alert">
                    {{ $rateLimitMessage }}
                </div>
            @endif

            @if(session('status'))
                <div class="auth-alert auth-alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="auth-alert auth-alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alert auth-alert-error" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form
                id="loginForm"
                class="auth-form"
                method="POST"
                action="{{ route('api.v1.login.attempt') }}"
                autocomplete="on"
            >
                @csrf

                <div class="auth-field">
                    <label for="login">Email address</label>

                    <input
                        type="email"
                        id="login"
                        name="login"
                        value="{{ old('login') }}"
                        placeholder="Enter your email address"
                        autocomplete="username"
                        inputmode="email"
                        required
                        class="@error('login') auth-invalid @enderror"
                    >
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>

                    <div class="auth-password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            class="@error('password') auth-invalid @enderror"
                        >

                        <button
                            type="button"
                            id="passwordToggle"
                            class="auth-password-toggle"
                            aria-label="Show password"
                            aria-pressed="false"
                            aria-controls="password"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit" id="loginButton">
                    Sign In
                </button>
            </form>

            <div class="auth-divider"></div>

            <div class="auth-help">
                <strong>Need assistance?</strong>
                <p>
                    Please contact your school librarian
                    for account-related concerns.
                </p>
            </div>
        </div>
    </div>
</section>

<dialog
    id="signInPopup"
    class="signin-orb"
    aria-labelledby="signInTitle"
    aria-describedby="signInDescription"
>
    <div class="signin-orb__content">
        <img
            class="signin-orb__logo"
            src="{{ asset('images/devaura-logo.png') }}"
            alt="DevAura"
        >

        <strong id="signInTitle" class="signin-orb__title">
            Signing in…
        </strong>

        <span id="signInDescription" class="signin-orb__description">
            Checking your library account.
        </span>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
    (() => {
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const password = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const popup = document.getElementById('signInPopup');

        function setPasswordVisible(visible) {
            password.type = visible ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(visible));
            passwordToggle.setAttribute(
                'aria-label',
                visible ? 'Hide password' : 'Show password'
            );
        }

        passwordToggle.addEventListener('click', () => {
            setPasswordVisible(password.type === 'password');
        });

        loginForm.addEventListener('submit', event => {
            if (loginButton.disabled) {
                event.preventDefault();
                return;
            }

            loginButton.disabled = true;
            loginButton.setAttribute('aria-busy', 'true');
            loginButton.textContent = 'Signing in…';

            try {
                sessionStorage.setItem('library-sign-in', 'pending');
            } catch {
                // Sign-in can continue when browser storage is unavailable.
            }

            if (typeof popup.showModal === 'function' && !popup.open) {
                popup.showModal();
            }
        });

        window.addEventListener('pagehide', () => {
            password.value = '';
            setPasswordVisible(false);
        });

        window.addEventListener('pageshow', event => {
            if (popup.open) {
                popup.close();
            }

            loginButton.disabled = false;
            loginButton.removeAttribute('aria-busy');
            loginButton.textContent = 'Sign In';

            try {
                sessionStorage.removeItem('library-sign-in');
            } catch {
                // The form also works without browser storage.
            }

            if (event.persisted) {
                password.value = '';
                setPasswordVisible(false);
                window.location.reload();
            }
        });
    })();
</script>
@endpush