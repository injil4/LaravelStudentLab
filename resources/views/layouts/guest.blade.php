<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tasks for Today') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --auth-cream: #fff8ed;
            --auth-blush: #ffeaf3;
            --auth-pink: #f7bad2;
            --auth-rose: #922653;
            --auth-magenta: #d63384;
            --auth-text: #58283e;
            --auth-border: #efc8d8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            color: var(--auth-text);
            background: linear-gradient(135deg, var(--auth-cream), var(--auth-blush), var(--auth-pink));
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .auth-page {
            display: grid;
            min-height: 100vh;
            place-items: center;
            padding: 36px 18px;
        }

        .auth-shell {
            width: min(100%, 470px);
        }

        .auth-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            margin: 0 auto 24px;
            color: var(--auth-rose);
            text-align: left;
            text-decoration: none;
        }

        .auth-brand-mark {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            border: 1px solid #e6a3be;
            border-radius: 15px;
            color: #fff8ed;
            background: linear-gradient(135deg, var(--auth-rose), var(--auth-magenta), #f178aa);
            box-shadow: 0 8px 18px rgba(146, 38, 83, 0.18);
            font-size: 25px;
        }

        .auth-brand-name {
            display: block;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .auth-brand-tagline {
            display: block;
            margin-top: 2px;
            color: #8a5269;
            font-size: 13px;
        }

        .auth-card {
            padding: 30px 32px;
            border: 1px solid var(--auth-border);
            border-radius: 20px;
            background: rgba(255, 253, 248, 0.97);
            box-shadow: 0 18px 45px rgba(146, 38, 83, 0.14);
        }

        .auth-card label {
            display: block;
            margin-bottom: 7px;
            color: var(--auth-rose);
            font-size: 14px;
            font-weight: 600;
        }

        .auth-card input:not([type="checkbox"]):not([type="submit"]) {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #e6a3be !important;
            border-radius: 10px !important;
            color: var(--auth-text) !important;
            background: #fffdf8 !important;
            box-shadow: none;
            font: inherit;
        }

        .auth-card input:not([type="checkbox"]):not([type="submit"]):focus {
            border-color: var(--auth-magenta) !important;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(214, 51, 132, 0.16) !important;
        }

        .auth-card input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--auth-rose);
        }

        .auth-card button {
            min-height: 42px;
            padding: 10px 18px;
            border: 0;
            border-radius: 10px;
            color: #fff8ed !important;
            background: linear-gradient(120deg, var(--auth-rose), var(--auth-magenta)) !important;
            box-shadow: 0 5px 14px rgba(146, 38, 83, 0.2);
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-card button:hover {
            background: var(--auth-rose) !important;
        }

        .auth-card a {
            color: var(--auth-rose) !important;
            text-underline-offset: 3px;
        }

        .auth-card a:hover {
            color: var(--auth-magenta) !important;
        }

        .auth-card .text-gray-500,
        .auth-card .text-gray-600,
        .auth-card .text-gray-700,
        .auth-card .text-gray-800 {
            color: var(--auth-text) !important;
        }

        .auth-card [role="alert"] {
            color: #b42318;
        }

        .auth-footer {
            margin: 18px 0 0;
            color: #8a5269;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 520px) {
            .auth-card { padding: 24px 20px; }
            .auth-brand-name { font-size: 20px; }
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <div class="auth-shell">
            <a class="auth-brand" href="{{ route('home') }}">
                <span class="auth-brand-mark" aria-hidden="true">★</span>
                <span>
                    <span class="auth-brand-name">Tasks for Today</span>
                    <span class="auth-brand-tagline">A little more organized, one task at a time.</span>
                </span>
            </a>

            <section class="auth-card">
                {{ $slot }}
            </section>

            <p class="auth-footer">Welcome back. Let’s make today productive.</p>
        </div>
    </main>
</body>
</html>
