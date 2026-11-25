<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Tasks for Today</title>
    <style>
        body { margin: 0; padding: 40px 16px; min-height: 100vh; font-family: Arial, sans-serif; color: #58283e; background: linear-gradient(135deg, #fff8ed, #ffeaf3, #f7bad2); }
        main { max-width: 760px; margin: auto; padding: 28px; background: #fffdf8; border: 1px solid #efc8d8; border-radius: 20px; }
        h1 { color: #922653; }
        a { color: #922653; }
    </style>
</head>
<body>
    <main>
        <h1>About Tasks for Today</h1>
        <p>This application helps users keep a simple list of tasks, update their status, and archive tasks they no longer need.</p>
        <p><a href="{{ route('tasks.index') }}">View the task list</a></p>
        <p><a href="{{ route('home') }}">Return to the home page</a></p>
    </main>
</body>
</html>
