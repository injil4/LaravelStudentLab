<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()
            ->where('is_archived', false)
            ->latest()
            ->get();

        return view('tasks.index', ['tasks' => $tasks]);
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
        ]);

        Task::create($validated + ['status' => 'pending']);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    public function edit(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', ['task' => $task]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:pending,done'],
        ]);

        $wasAlreadyDone = $task->status === 'done';
        $task->update($validated);

        if (! $wasAlreadyDone && $task->status === 'done') {
            Mail::to(config('mail.task_notification_to'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $task->update(['is_archived' => true]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully!');
    }
}
