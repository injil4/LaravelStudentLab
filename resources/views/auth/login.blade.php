<x-guest-layout>
    <div class="login-heading">
        <h1 class="login-title">Welcome back</h1>
        <p class="login-subtitle">Sign in to continue to your account.</p>
    </div>

    @if (session('status'))
        <div class="login-status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="login-field">
            <label for="email" class="login-label">Email</label>
            <input
                id="email"
                class="login-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
            >

            @error('email')
                <p class="login-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="login-field">
            <label for="password" class="login-label">Password</label>
            <input
                id="password"
                class="login-input"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            >

            @error('password')
                <p class="login-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="login-options">
            <label for="remember_me" class="remember-label">
                <input
                    id="remember_me"
                    class="remember-checkbox"
                    type="checkbox"
                    name="remember"
                >
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="login-link" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" class="login-submit">
            Log in
        </button>

        @if (Route::has('register'))
            <p class="login-register">
                Don’t have an account?
                <a class="login-link" href="{{ route('register') }}">Register</a>
            </p>
        @endif
    </form>

    <style>
        .login-heading {
            margin-bottom: 25px;
            text-align: center;
        }

        .login-title {
            margin: 0;
            color: #8f1f50;
            font-size: 28px;
            font-weight: 700;
            line-height: 1.2;
        }

        .login-subtitle {
            margin: 9px 0 0;
            color: #8b6174;
            font-size: 14px;
        }

        .login-form {
            display: grid;
            gap: 18px;
            margin: 0;
        }

        .login-field {
            display: grid;
            gap: 7px;
        }

        .login-label {
            color: #54243a;
            font-size: 14px;
            font-weight: 600;
        }

        .login-input {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #e7bfd0;
            border-radius: 11px;
            background: #fffafd;
            color: #381828;
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .login-input:focus {
            border-color: #c21e66;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(194, 30, 102, 0.12);
        }

        .login-input::placeholder {
            color: #b28a9c;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #715164;
            font-size: 13px;
        }

        .remember-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #b51f60;
        }

        .login-link {
            color: #a21e59;
            font-size: 13px;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .login-link:hover {
            color: #d11e70;
        }

        .login-submit {
            width: 100%;
            min-height: 48px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(90deg, #9f1d58, #d51f73);
            color: #fff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(159, 29, 88, 0.2);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .login-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 11px 22px rgba(159, 29, 88, 0.27);
        }

        .login-register {
            margin: 0;
            color: #715164;
            font-size: 13px;
            text-align: center;
        }

        .login-status {
            margin-bottom: 16px;
            color: #167447;
            font-size: 14px;
            text-align: center;
        }

        .login-error {
            margin: 0;
            color: #c0264b;
            font-size: 12px;
        }

        @media (max-width: 420px) {
            .login-title {
                font-size: 25px;
            }

            .login-options {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</x-guest-layout>