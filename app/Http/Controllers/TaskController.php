<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Get all tasks
    public function index()
    {
        $tasks = Task::latest()->get();

        return response()->json($tasks);
    }

    // Add a new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

       $task = Task::create([
    'title' => $request->title,
    'is_completed' => false,
]);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task,
        ], 201);
    }

    // Update a task
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
    'title' => $request->title,
]);

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $task,
        ]);
    }

    // Delete a task
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }
    public function toggle(Task $task)
{
    $task->is_completed = !$task->is_completed;
    $task->save();

    return response()->json($task);
}
}