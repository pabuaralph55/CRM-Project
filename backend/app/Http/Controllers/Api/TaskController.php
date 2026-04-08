<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(Task::where('owner_id', $request->user()->id)->with('deal')->latest()->paginate(10));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'due_date' => ['nullable', 'date'],
            'deal_id' => ['nullable', 'exists:deals,id'],
        ]);

        $task = Task::create([...$validated, 'owner_id' => $request->user()->id]);

        return response()->json($task->load('deal'), 201);
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        abort_unless($task->owner_id === $request->user()->id, 403);
        return response()->json($task->load('deal'));
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        abort_unless($task->owner_id === $request->user()->id, 403);
        $task->update($request->only(['title', 'description', 'status', 'due_date', 'deal_id']));
        return response()->json($task->load('deal'));
    }

    public function destroy(Request $request, Task $task): JsonResponse
    {
        abort_unless($task->owner_id === $request->user()->id, 403);
        $task->delete();
        return response()->json(status: 204);
    }
}
