<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Task</title>
    <style>
        * { box-sizing: border-box; }
        html { min-height: 100vh; background: linear-gradient(135deg, #fff8ed, #ffeaf3, #f7bad2); }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            width: calc(100% - 32px);
            max-width: 760px;
            margin: 40px auto;
            padding: 28px;
            color: #58283e;
            background: #fff8ed;
            border: 1px solid #efc8d8;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(146, 38, 83, 0.12);
        }
        h1 { margin: 0 0 24px; padding: 24px; color: #fff8ed; background: linear-gradient(115deg, #922653, #d63384, #f178aa); border-radius: 18px; }
        form { padding: 24px; background: #fffdf8; border: 1px solid #efc8d8; border-radius: 16px; }
        label { display: block; margin: 0 0 8px; color: #922653; font-weight: 600; }
        input, select { width: 100%; margin-bottom: 18px; padding: 12px 14px; color: #58283e; background: #fff8ed; border: 1px solid #e6a3be; border-radius: 10px; font: inherit; }
        input:focus, select:focus { outline: 2px solid #d63384; outline-offset: 2px; }
        .error { margin: -10px 0 16px; color: #b42318; font-size: 14px; }
        button, .back { display: inline-block; padding: 12px 18px; border: 1px solid #922653; border-radius: 12px; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        button { color: #fff8ed; background: #922653; }
        .back { color: #922653; background: #fff8ed; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px; }
        @media (max-width: 600px) { body { margin: 20px auto; padding: 16px; } form { padding: 18px; } }
    </style>
</head>
<body>
    <h1>Edit Task</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Task title</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $task->title) }}"
            maxlength="100"
            required
            @error('title') aria-invalid="true" @enderror
        >
        @error('title')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
            <option value="done" @selected(old('status', $task->status) === 'done')>Done</option>
        </select>
        @error('status')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        <div class="actions">
            <button type="submit">Save Changes</button>
            <a class="back" href="{{ route('tasks.index') }}">Back to Task List</a>
        </div>
    </form>
</body>
</html>
