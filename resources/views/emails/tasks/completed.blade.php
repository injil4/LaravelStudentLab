<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task completed</title>
</head>
<body>
    <h1>Task completed</h1>
    <p>The following task was marked as done:</p>
    <p><strong>{{ $task->title }}</strong></p>
    <p>Task ID: {{ $task->id }}</p>
</body>
</html>
