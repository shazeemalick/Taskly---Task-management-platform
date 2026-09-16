<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Http\Request;

class ApiTaskController extends Controller
{
    /**
     * Get tasks for a specific workspace.
     */
    public function index(Request $request, $workspaceId)
    {
        $workspace = Workspace::findOrFail($workspaceId);
        $tasks = $workspace->tasks()
            ->whereNull('parent_id')
            ->with(['subTasks', 'assignees', 'attachments', 'comments.user'])
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tasks
        ]);
    }

    /**
     * Update task status (Flutter toggle logic).
     */
    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|string|in:To Do,Done'
        ]);

        $task->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Objective status synchronized.',
            'data' => $task
        ]);
    }

    /**
     * Get a single task with all tactical intel.
     */
    public function show(Request $request, $id)
    {
        $task = Task::with(['subTasks', 'assignees', 'attachments.creator', 'creator', 'comments.user'])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $task
        ]);
    }

    /**
     * Create a new sub-objective (subtask).
     */
    public function storeSubtask(Request $request, $id)
    {
        $parentTask = Task::findOrFail($id);
        $userId = $request->header('X-USER-ID');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $subTask = $parentTask->subTasks()->create([
            'workspace_id' => $parentTask->workspace_id,
            'owner_id' => $userId,
            'title' => $validated['title'],
            'status' => 'To Do',
            'priority' => 'Medium',
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $subTask
        ], 201);
    }

    /**
     * Dispatch tactical comms (comment).
     */
    public function storeComment(Request $request, $id)
    {
        $userId = $request->header('X-USER-ID');

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment = \App\Models\TaskComment::create([
            'task_id' => $id,
            'user_id' => $userId,
            'content' => $validated['content'],
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $comment->load('user')
        ], 201);
    }

    /**
     * Create a new task (Objective).
     */
    public function store(Request $request, $workspaceId)
    {
        $workspace = Workspace::findOrFail($workspaceId);
        $userId = $request->header('X-USER-ID');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Low,Medium,High',
            'due_date' => 'nullable|date',
        ]);

        $task = $workspace->tasks()->create([
            'owner_id' => $userId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'priority' => $validated['priority'],
            'status' => 'To Do',
            'due_date' => $validated['due_date'],
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $task->load(['assignees', 'subTasks', 'comments.user'])
        ], 201);
    }
}
