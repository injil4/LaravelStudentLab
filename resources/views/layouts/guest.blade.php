<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tasks for Today') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            color: #4a1830;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background:
                radial-gradient(circle at 8% 12%, rgba(255, 255, 255, 0.9), transparent 32%),
                linear-gradient(135deg, #fff7f3 0%, #fde6f1 55%, #f5c5dc 100%);
        }

        .auth-shell {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            width: min(100%, 1050px);
            min-height: 600px;
            overflow: hidden;
            border: 1px solid #f2c3d7;
            border-radius: 24px;
            background: #fffdfb;
            box-shadow: 0 26px 70px rgba(145, 31, 82, 0.2);
        }

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 36px;
            overflow: hidden;
            color: #fff;
            background: linear-gradient(145deg, #a91555, #d82d82);
        }

        .brand-panel::before,
        .brand-panel::after {
            position: absolute;
            content: "";
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-panel::before {
            right: -150px;
            bottom: 70px;
            width: 320px;
            height: 320px;
        }

        .brand-panel::after {
            right: -95px;
            bottom: 125px;
            width: 210px;
            height: 210px;
        }

        .brand-header,
        .brand-message,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-symbol {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            font-size: 24px;
        }

        .brand-name {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .brand-caption {
            margin: 3px 0 0;
            font-size: 9px;
            letter-spacing: 0.15em;
        }

        .brand-eyebrow {
            margin: 0 0 14px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.16em;
        }

        .brand-message h1 {
            max-width: 430px;
            margin: 0;
            font-size: clamp(36px, 4vw, 52px);
            font-weight: 700;
            line-height: 1.08;
        }

        .brand-description {
            max-width: 390px;
            margin: 18px 0 0;
            font-size: 14px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
        }

        .brand-footer {
            margin: 30px 0 0;
            font-size: 10px;
            color: rgba(255, 255, 255, 0.85);
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: #fffdfb;
        }

        .form-content {
            width: 100%;
            max-width: 420px;
            margin: auto;
        }

        .form-eyebrow {
            margin: 0 0 8px;
            color: #c51e69;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.17em;
        }

        .form-title {
            margin: 0;
            color: #641a3c;
            font-size: 25px;
            font-weight: 700;
        }

        .form-description {
            margin: 7px 0 24px;
            color: #8e5570;
            font-size: 12px;
        }

        .form-content label {
            color: #4a1830;
            font-size: 12px;
            font-weight: 500;
        }

        .form-content input:not([type="checkbox"]) {
            display: block;
            width: 100%;
            min-height: 40px;
            margin-top: 6px;
            padding: 9px 11px;
            border: 1px solid #e8bfd0;
            border-radius: 8px;
            background: #fff;
            color: #4a1830;
            font-size: 13px;
        }

        .form-content input:not([type="checkbox"]):focus {
            border-color: #d82d82;
            outline: 2px solid rgba(216, 45, 130, 0.16);
            outline-offset: 1px;
        }

        .form-content input[type="checkbox"] {
            accent-color: #b51f60;
        }

        .form-content button {
            border: 0;
            border-radius: 8px;
            background: #b51f60;
            color: #fff;
        }

        .form-content button:hover {
            background: #94194d;
        }

        .form-content a {
            color: #a91555;
        }

        .form-content a:hover {
            color: #d82d82;
        }

        @media (max-width: 760px) {
            .auth-page {
                padding: 18px;
            }

            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: 0;
            }

            .brand-panel {
                min-height: 270px;
                padding: 26px;
            }

            .brand-message {
                margin: 36px 0 20px;
            }

            .brand-message h1 {
                font-size: 36px;
            }

            .brand-footer {
                margin-top: 5px;
            }

            .form-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <div class="auth-shell">
            <aside class="brand-panel">
                <div class="brand-header">
                    <span class="brand-symbol" aria-hidden="true">★</span>

                    <div>
                        <p class="brand-name">Tasks for Today</p>
                        <p class="brand-caption">TASK &amp; RECORD MANAGEMENT</p>
                    </div>
                </div>

                <div class="brand-message">
                    <p class="brand-eyebrow">TASKS, CUSTOMERS &amp; USERS</p>
                    <h1>Keep your work organized.</h1>
                    <p class="brand-description">
                        Manage tasks, customer records, and user accounts in one secure workspace.
                    </p>
                </div>

                <p class="brand-footer">Small steps still move you forward.</p>
            </aside>

            <section class="form-panel">
                <div class="form-content">
                    @if (request()->routeIs('register'))
                        <p class="form-eyebrow">GET STARTED</p>
                        <h2 class="form-title">Create your account</h2>
                        <p class="form-description">Enter your details to get started.</p>
                    @else
                        <p class="form-eyebrow">WELCOME BACK</p>
                        <h2 class="form-title">Sign in to Tasks for Today</h2>
                        <p class="form-description">Sign in to manage your tasks and records.</p>
                    @endif

                    {{ $slot }}
                </div>
            </section>
        </div>
    </main>
</body>
</html>