<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel POS')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #702544;
            background: linear-gradient(
                135deg,
                #fff7fb 0%,
                #fce7f3 50%,
                #f9a8d4 100%
            );
            background-attachment: fixed;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.65);
            clip-path: polygon(
                50% 0%, 61% 35%, 98% 35%,
                68% 57%, 79% 91%, 50% 70%,
                21% 91%, 32% 57%, 2% 35%, 39% 35%
            );
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            top: 50px;
            right: 5%;
            transform: rotate(15deg);
        }

        body::after {
            bottom: 40px;
            left: 4%;
            width: 110px;
            height: 110px;
            transform: rotate(-20deg);
        }

        main {
            position: relative;
            z-index: 1;
            width: 100%;
            margin: 0;
        }

        /* Edge-to-edge navigation banner */
        nav {
            position: relative !important;
            left: calc(50% - 50vw) !important;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            width: 100vw !important;
            max-width: none !important;
            margin: 0 0 24px !important;
            padding: 16px 30px;
            border: 1px solid white;
            border-radius: 0;
            background: linear-gradient(110deg, #9d174d, #db2777);
            box-shadow: 0 8px 24px rgba(190, 24, 93, 0.18);
        }

        .brand {
            margin-right: auto;
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        nav a {
            padding: 9px 14px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        nav form {
            margin: 0;
        }

        /* Centered page content */
        .card {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 30px;
            background: white;
            border: 1px solid white;
            border-radius: 24px;
            box-shadow: 0 18px 50px rgba(190, 24, 93, 0.14);
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin: -30px -30px 28px;
            padding: 30px;
            border-radius: 23px 23px 0 0;
            background: linear-gradient(110deg, #9d174d, #be185d, #db2777);
        }

        h1 {
            margin: 0;
            color: white;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        h1::before {
            content: none;
        }

        /* Tables */
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #fbcfe8;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 540px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 18px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #fce7f3;
        }

        th {
            color: #9d174d;
            background: #fff0f6;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        td {
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        tbody tr:nth-child(even) {
            background: #fff8fb;
        }

        tbody tr:hover {
            background: #fce7f3;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Form fields */
        .field {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #9d174d;
            font-size: 14px;
            font-weight: 700;
        }

        input:not([type="checkbox"]),
        textarea,
        select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #f9a8d4;
            border-radius: 12px;
            background: #fffafd;
            color: #702544;
            font: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="checkbox"] {
            width: auto;
            accent-color: #db2777;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #db2777;
            background: white;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.14);
        }

        input[aria-invalid="true"] {
            border-color: #be123c;
        }

        /* Buttons */
        button,
        .button {
            display: inline-block;
            min-height: 44px;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(120deg, #db2777, #be185d);
            color: white;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 5px 14px rgba(219, 39, 119, 0.2);
        }

        button:hover,
        .button:hover {
            background: #9d174d;
            color: white;
        }

        .secondary {
            background: #fce7f3;
            color: #9d174d;
            box-shadow: none;
        }

        .secondary:hover {
            background: #fbcfe8;
            color: #831843;
        }

        .page-header .button {
            background: white;
            color: #be185d;
            box-shadow: 0 5px 15px rgba(157, 23, 77, 0.15);
        }

        .page-header .button:hover {
            background: #fff0f6;
            color: #9d174d;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        /* Messages */
        .notice {
            margin: 0 0 24px;
            padding: 15px 18px;
            border: 1px solid #f9a8d4;
            border-radius: 12px;
            background: #fff0f6;
            color: #9d174d;
            font-weight: 600;
        }

        .error {
            margin: 8px 0 0;
            color: #be123c;
            font-size: 13px;
            font-weight: 600;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid #db2777;
            outline-offset: 3px;
        }

        /* Smaller screens */
        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            nav {
                padding: 16px;
                gap: 6px;
            }

            .brand {
                width: 100%;
                margin-bottom: 8px;
            }

            .card {
                padding: 20px;
            }

            .page-header {
                margin: -20px -20px 24px;
                padding: 24px 20px;
            }

            h1 {
                font-size: 24px;
            }

            .page-header .button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main>
        <nav aria-label="Main navigation">
            <span class="brand">Laravel POS</span>

            @auth
                <a href="{{ route('customers.index') }}">Customers</a>
                <a href="{{ route('users.index') }}">User Accounts</a>
                <a href="{{ route('tasks.index') }}">Tasks</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log In</a>
            @endauth
        </nav>

        @if (session('success'))
            <p class="notice" role="status">
                {{ session('success') }}
            </p>
        @endif

        <section class="card">
            @yield('content')
        </section>
    </main>
</body>
</html>