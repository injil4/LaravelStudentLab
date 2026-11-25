<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Tasks</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff8ed, #ffeaf3, #f7bad2);
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            width: calc(100% - 32px);
            max-width: 950px;
            margin: 40px auto;
            padding: 28px;
            color: #58283e;
            background: #fff8ed;
            border: 1px solid #efc8d8;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(146, 38, 83, 0.12);
        }

        h1 {
            position: relative;
            margin: 0 0 24px;
            padding: 32px 80px 32px 28px;
            color: #fff8ed;
            background: linear-gradient(115deg, #922653, #d63384, #f178aa);
            border-radius: 18px;
            font-size: 36px;
        }

        .star {
            position: absolute;
            right: 24px;
            top: 50%;
            color: #fff1cf;
            font-size: 44px;
            transform: translateY(-50%) rotate(12deg);
        }

        .button {
            display: inline-block;
            padding: 12px 18px;
            color: #fff8ed;
            background: #922653;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .button:hover {
            background: #782044;
        }

        .button:focus-visible {
            outline: 3px solid #d63384;
            outline-offset: 3px;
        }

        .success {
            padding: 14px 16px;
            color: #276338;
            background: #f4faef;
            border: 1px solid #bad6b4;
            border-radius: 12px;
        }

        .table-container {
            margin-top: 24px;
            overflow-x: auto;
            border: 1px solid #efc8d8;
            border-radius: 14px;
            background: #fffdf8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid #efc8d8;
            text-align: left;
            overflow-wrap: anywhere;
        }

        th {
            color: #6b2343;
            background: #f7bad2;
        }

        tbody tr:nth-child(even) {
            background: #fff0f5;
        }

        tbody tr:hover {
            background: #ffeaf3;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            color: #782044;
            background: #ffeaf3;
            border: 1px solid #efb3ce;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            padding: 24px;
            text-align: center;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .small-button {
            display: inline-block;
            padding: 8px 11px;
            border: 0;
            border-radius: 9px;
            color: #fff8ed;
            background: #922653;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .archive-button {
            background: #782044;
        }

        .top-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .top-links a {
            color: #922653;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            body {
                margin: 20px auto;
                padding: 16px;
            }

            h1 {
                padding: 26px 65px 26px 20px;
                font-size: 28px;
            }

            th, td {
                padding: 12px 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="top-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        @guest
            @if (\Illuminate\Support\Facades\Route::has('login'))
                <a href="{{ route('login') }}">Log in to manage tasks</a>
            @endif
        @endguest
    </div>

    <h1>
        My Tasks
        <span class="star" aria-hidden="true">★</span>
    </h1>

    @auth
        <p>
            <a class="button" href="{{ route('tasks.create') }}">
                + Add New Task
            </a>
        </p>
    @endauth

    @if (session('success'))
        <p class="success" role="status">
            {{ session('success') }}
        </p>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Task Title</th>
                    <th scope="col">Status</th>
                    @auth
                        <th scope="col">Actions</th>
                    @endauth
                </tr>
            </thead>

            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>
                            <span class="status">
                                {{ ucfirst($task->status) }}
                            </span>
                        </td>
                        @auth
                            <td>
                                <div class="actions">
                                    <a class="small-button" href="{{ route('tasks.edit', $task) }}">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Archive this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-button archive-button" type="submit">Archive</button>
                                    </form>
                                </div>
                            </td>
                        @endauth
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->check() ? 4 : 3 }}" class="empty">
                            No tasks found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
