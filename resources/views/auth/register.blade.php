<x-guest-layout>
    <style>
        .auth-card .register-heading { margin: 0 0 6px; color: #922653; font-size: 25px; font-weight: 800; }
        .auth-card .register-description { margin: 0 0 24px; color: #8a5269; font-size: 14px; }
        .auth-card .register-field { position: relative; margin: 0 0 18px; }
        .auth-card .register-field input[type="text"],
        .auth-card .register-field input[type="email"],
        .auth-card .register-field input[type="password"] {
            width: 100%;
            height: 58px;
            padding: 20px 48px 8px 14px !important;
            border: 1px solid #e6a3be !important;
            border-radius: 11px !important;
            color: #58283e !important;
            background: #fffdf8 !important;
            font: inherit;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .auth-card .register-field input:focus {
            border-color: #d63384 !important;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(214, 51, 132, .15) !important;
        }
        .auth-card .register-field label {
            position: absolute !important;
            top: 50%;
            left: 14px;
            z-index: 1;
            margin: 0 !important;
            padding: 0 4px;
            color: #8a5269;
            background: #fffdf8;
            font-size: 14px;
            font-weight: 500;
            pointer-events: none;
            transform: translateY(-50%);
            transform-origin: left center;
            transition: top .18s ease, color .18s ease, font-size .18s ease;
        }
        .auth-card .register-field input:focus + label,
        .auth-card .register-field input:not(:placeholder-shown) + label {
            top: 0;
            color: #922653;
            font-size: 11px;
            font-weight: 700;
            transform: translateY(-50%);
        }
        .auth-card .register-field input.is-invalid { border-color: #b42318 !important; }
        .auth-card .register-error { margin: 6px 2px 0; color: #b42318; font-size: 12px; }
        .auth-card .register-password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            display: grid;
            width: 36px;
            height: 36px;
            min-height: 0;
            place-items: center;
            padding: 0 !important;
            border: 0;
            border-radius: 8px;
            color: #922653 !important;
            background: transparent !important;
            box-shadow: none !important;
            cursor: pointer;
            transform: translateY(-50%);
        }
        .auth-card .register-password-toggle:hover { color: #d63384 !important; background: #ffeaf3 !important; }
        .auth-card .register-password-toggle:focus-visible { outline: 2px solid #d63384; outline-offset: 2px; }
        .auth-card .register-password-toggle svg { width: 20px; height: 20px; }
        .auth-card .register-actions { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-top: 22px; }
        .auth-card .register-actions a { color: #922653 !important; font-size: 13px; text-decoration: underline; text-underline-offset: 3px; }
        .auth-card .register-submit { min-width: 120px; }
        @media (max-width: 460px) {
            .auth-card .register-heading { font-size: 23px; }
            .auth-card .register-actions { align-items: flex-start; flex-direction: column; }
            .auth-card .register-submit { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .auth-card .register-field input,
            .auth-card .register-field label { transition: none; }
        }
    </style>

    <h1 class="register-heading">Create your account</h1>
    <p class="register-description">Sign up to organize your tasks for today.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="register-field">
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder=" "
                required
                autofocus
                autocomplete="name"
                @class(['is-invalid' => $errors->has('name')])
                @if ($errors->has('name')) aria-describedby="name-error" @endif
            >
            <label for="name">Name</label>
            @error('name')
                <p class="register-error" id="name-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="register-field">
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder=" "
                required
                autocomplete="username"
                @class(['is-invalid' => $errors->has('email')])
                @if ($errors->has('email')) aria-describedby="email-error" @endif
            >
            <label for="email">Email</label>
            @error('email')
                <p class="register-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="register-field">
            <input
                id="password"
                type="password"
                name="password"
                placeholder=" "
                required
                autocomplete="new-password"
                @class(['is-invalid' => $errors->has('password')])
                @if ($errors->has('password')) aria-describedby="password-error" @endif
            >
            <label for="password">Password</label>
            <button class="register-password-toggle" type="button" aria-label="Show password" aria-controls="password" aria-pressed="false" title="Show password">
                <svg data-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3l18 18"></path><path d="M10.6 10.7a2 2 0 0 0 2.7 2.7"></path>
                    <path d="M9.9 5.3A10.8 10.8 0 0 1 12 5c5.2 0 8.5 5 9.5 7a12.7 12.7 0 0 1-3.1 3.8"></path><path d="M6.2 6.3A13.1 13.1 0 0 0 2.5 12c1 2 4.3 7 9.5 7 1 0 2-.2 2.8-.5"></path>
                </svg>
                <svg data-eye-on viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                    <path d="M2.5 12s3.2-7 9.5-7 9.5 7 9.5 7-3.2 7-9.5 7-9.5-7-9.5-7Z"></path><circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
            @error('password')
                <p class="register-error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="register-field">
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder=" "
                required
                autocomplete="new-password"
                @class(['is-invalid' => $errors->has('password_confirmation')])
                @if ($errors->has('password_confirmation')) aria-describedby="password-confirmation-error" @endif
            >
            <label for="password_confirmation">Confirm Password</label>
            <button class="register-password-toggle" type="button" aria-label="Show confirmation password" aria-controls="password_confirmation" aria-pressed="false" title="Show password">
                <svg data-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3l18 18"></path><path d="M10.6 10.7a2 2 0 0 0 2.7 2.7"></path>
                    <path d="M9.9 5.3A10.8 10.8 0 0 1 12 5c5.2 0 8.5 5 9.5 7a12.7 12.7 0 0 1-3.1 3.8"></path><path d="M6.2 6.3A13.1 13.1 0 0 0 2.5 12c1 2 4.3 7 9.5 7 1 0 2-.2 2.8-.5"></path>
                </svg>
                <svg data-eye-on viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                    <path d="M2.5 12s3.2-7 9.5-7 9.5 7 9.5 7-3.2 7-9.5 7-9.5-7-9.5-7Z"></path><circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
            @error('password_confirmation')
                <p class="register-error" id="password-confirmation-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="register-actions">
            <a href="{{ route('login') }}">Already registered?</a>
            <button class="register-submit" type="submit">Register</button>
        </div>
    </form>

    <script>
        document.querySelectorAll('.register-password-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.getAttribute('aria-controls'));
                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(showPassword));
                button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
                button.title = showPassword ? 'Hide password' : 'Show password';
                button.querySelector('[data-eye-off]').hidden = showPassword;
                button.querySelector('[data-eye-on]').hidden = !showPassword;
            });
        });
    </script>
</x-guest-layout>
