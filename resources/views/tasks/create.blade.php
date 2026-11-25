<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Task</title>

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

        form {
            padding: 24px;
            background: #fffdf8;
            border: 1px solid #efc8d8;
            border-radius: 16px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #922653;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            color: #58283e;
            background: #fff8ed;
            border: 1px solid #e6a3be;
            border-radius: 10px;
            font: inherit;
        }

        input:focus {
            outline: 2px solid #d63384;
            outline-offset: 2px;
        }

        .error {
            margin: 10px 0 0;
            color: #b42318;
            font-size: 14px;
        }

        button, .back {
            display: inline-block;
            padding: 12px 18px;
            border: 1px solid #922653;
            border-radius: 12px;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        button {
            margin-top: 20px;
            color: #fff8ed;
            background: #922653;
        }

        button:hover {
            background: #782044;
        }

        .back {
            color: #922653;
            background: #fff8ed;
        }

        .back:hover {
            background: #ffeaf3;
        }

        button:focus-visible, .back:focus-visible {
            outline: 3px solid #d63384;
            outline-offset: 3px;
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

            form {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
    <h1>
        Create New Task
        <span class="star" aria-hidden="true">★</span>
    </h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label for="title">Task Title:</label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
            placeholder="Enter task title"
            @error('title')
                aria-invalid="true"
                aria-describedby="title-error"
            @enderror
        >

        @error('title')
            <p class="error" id="title-error" role="alert">
                {{ $message }}
            </p>
        @enderror

        <button type="submit">Save Task</button>
    </form>

    <p>
        <a class="back" href="{{ route('tasks.index') }}">
            ← Back to Task List
        </a>
    </p>
</body>
</html>