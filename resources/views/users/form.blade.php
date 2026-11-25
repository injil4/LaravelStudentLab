@extends('layouts.pos')

@section('title', $user->exists ? 'Edit User' : 'Create User')

@section('content')
    <style>
        .user-form .floating-field {
            position: relative;
            margin-bottom: 24px;
        }

        .user-form .floating-field input {
            width: 100%;
            height: 62px;
            padding: 25px 16px 9px;
            border: 1px solid #f9a8d4;
            border-radius: 12px;
            background: #fffafd;
            color: #702544;
            font-family: inherit;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .user-form .floating-field label {
            position: absolute;
            top: 20px;
            left: 16px;
            margin: 0;
            color: #9d526f;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.2;
            cursor: text;
            transition: top 0.2s, font-size 0.2s, color 0.2s;
        }

        .user-form .floating-field input:focus + label,
        .user-form .floating-field input:not(:placeholder-shown) + label {
            top: 8px;
            color: #be185d;
            font-size: 11px;
            font-weight: 700;
        }

        .user-form .floating-field input:focus {
            outline: none;
            border-color: #db2777;
            background: white;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.12);
        }

        .user-form input[aria-invalid="true"] {
            border-color: #be123c;
        }

        .user-form .floating-field input[aria-invalid="true"] {
            border-color: #be123c;
        }

        .user-form .error {
            margin-top: 8px;
            color: #be123c;
            font-size: 13px;
        }

        .user-form .password-help {
            margin: 0 0 20px;
            color: #9d526f;
            font-size: 14px;
        }

        /* Password eye buttons */
        .user-form .password-field input {
            padding-right: 64px;
        }

        .user-form .password-toggle {
            position: absolute;
            top: 9px;
            right: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            min-height: 44px;
            padding: 0;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: #be185d;
            box-shadow: none;
            cursor: pointer;
        }

        .user-form .password-toggle:hover {
            background: #fce7f3;
            color: #9d174d;
        }

        .user-form .password-toggle:focus-visible {
            outline: 2px solid #db2777;
            outline-offset: 2px;
        }

        .user-form .password-toggle .eye-slash {
            display: none;
        }

        .user-form .password-toggle[data-visible="true"] .eye-slash {
            display: block;
        }

        /* Profile picture */
        .user-form .avatar-field {
            margin-top: 28px;
            margin-bottom: 24px;
        }

        .user-form .current-avatar {
            display: block;
            width: 90px;
            height: 90px;
            margin-bottom: 16px;
            border: 3px solid #f9a8d4;
            border-radius: 50%;
            background: #fff0f6;
            object-fit: cover;
        }

        .user-form .avatar-field input[type="file"] {
            width: 100%;
            height: auto;
            padding: 12px;
            border-radius: 12px;
            background: #fffafd;
            color: #702544;
        }

        .user-form .avatar-field input::file-selector-button {
            margin-right: 12px;
            padding: 9px 14px;
            border: none;
            border-radius: 8px;
            background: #fce7f3;
            color: #9d174d;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .user-form .avatar-field input::file-selector-button:hover {
            background: #fbcfe8;
        }

        .user-form .photo-help {
            display: block;
            margin-top: 8px;
            color: #9d526f;
            font-size: 13px;
        }

        @media (prefers-reduced-motion: reduce) {
            .user-form .floating-field input,
            .user-form .floating-field label {
                transition: none;
            }
        }
    </style>

    <div class="page-header">
        <h1>
            {{ $user->exists ? 'Edit User' : 'Create User' }}
        </h1>
    </div>

    <form
        class="user-form"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $user->exists
            ? route('users.update', $user)
            : route('users.store') }}"
        novalidate
    >
        @csrf

        @if ($user->exists)
            @method('PUT')
        @endif

        {{-- Username, full name, and email --}}
        @foreach ([
            'username' => 'Username',
            'full_name' => 'Full Name',
            'email' => 'Email Address',
        ] as $field => $label)
            <div class="floating-field">
                <input
                    type="{{ $field === 'email' ? 'email' : 'text' }}"
                    id="user_{{ $field }}"
                    name="{{ $field }}"
                    value="{{ old(
                        $field,
                        $field === 'full_name'
                            ? ($user->full_name ?? $user->name)
                            : $user->$field
                    ) }}"
                    placeholder=" "
                    maxlength="{{ $field === 'username' ? 50 : 255 }}"
                    autocomplete="{{ $field === 'full_name' ? 'name' : $field }}"
                    required
                    @error($field)
                        aria-invalid="true"
                        aria-describedby="{{ $field }}_error"
                    @enderror
                >

                <label for="user_{{ $field }}">
                    {{ $label }}
                </label>

                @error($field)
                    <p class="error" id="{{ $field }}_error">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach

        {{-- Password instructions when editing --}}
        @if ($user->exists)
            <p class="password-help">
                Leave the password fields blank to keep the current password.
            </p>
        @endif

        {{-- Password and confirmation --}}
        @foreach ([
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
        ] as $field => $label)
            <div class="floating-field password-field">
                <input
                    type="password"
                    id="user_{{ $field }}"
                    name="{{ $field }}"
                    placeholder=" "
                    autocomplete="new-password"
                    @if (!$user->exists)
                        required
                    @endif
                    @error($field)
                        aria-invalid="true"
                        aria-describedby="{{ $field }}_error"
                    @enderror
                >

                <label for="user_{{ $field }}">
                    {{ $label }}
                </label>

                <button
                    type="button"
                    class="password-toggle"
                    data-password-toggle
                    data-visible="false"
                    data-label="{{ strtolower($label) }}"
                    aria-controls="user_{{ $field }}"
                    aria-label="Show {{ strtolower($label) }}"
                    title="Show {{ strtolower($label) }}"
                >
                    <svg
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                        focusable="false"
                    >
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path class="eye-slash" d="M3 3 21 21"/>
                    </svg>
                </button>

                @error($field)
                    <p class="error" id="{{ $field }}_error">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach

        {{-- Profile picture upload --}}
        <div class="field avatar-field">
            <label for="avatar">Profile Picture</label>

            @if ($user->avatar)
                <img
                    class="current-avatar"
                    src="{{ asset('storage/' . $user->avatar) }}"
                    alt="Current profile picture"
                    width="90"
                    height="90"
                >
            @endif

            <input
                type="file"
                id="avatar"
                name="avatar"
                accept="image/jpeg,image/png,image/webp"
                aria-describedby="avatar_help{{ $errors->has('avatar') ? ' avatar_error' : '' }}"
                @error('avatar')
                    aria-invalid="true"
                @enderror
            >

            <small class="photo-help" id="avatar_help">
                JPG, PNG, or WEBP. Maximum size: 2 MB.
            </small>

            @if ($user->exists && $user->avatar)
                <small class="photo-help">
                    Choose a new picture to replace the current one.
                </small>
            @endif

            @error('avatar')
                <p class="error" id="avatar_error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Submit and cancel --}}
        <div class="actions">
            <button type="submit">
                {{ $user->exists ? 'Save Changes' : 'Create User' }}
            </button>

            <a
                class="button secondary"
                href="{{ route('users.index') }}"
            >
                Cancel
            </a>
        </div>
    </form>

    <script>
        document.querySelectorAll('.user-form [data-password-toggle]')
            .forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(
                        button.getAttribute('aria-controls')
                    );

                    const showPassword = input.type === 'password';

                    input.type = showPassword ? 'text' : 'password';

                    button.dataset.visible = String(showPassword);

                    const action = showPassword ? 'Hide' : 'Show';
                    const description = action + ' ' + button.dataset.label;

                    button.setAttribute('aria-label', description);
                    button.setAttribute('title', description);
                });
            });
    </script>
@endsection