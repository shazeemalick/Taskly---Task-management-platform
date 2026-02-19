<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Workspace;
use App\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index($workspace_id): JsonResponse
    {
        $user = Auth::user();
        $workspace = $user->workspaces()->find($workspace_id);

        if (!$workspace) {
            return response()->json(['success' => false, 'message' => 'Workspace not found or access denied.'], 404);
        }

        $tasks = $workspace->tasks()->with(['creator', 'assignees'])->get();

        return response()->json([
            'success' => true,
            'data' => TaskResource::collection($tasks),
            'message' => 'Tasks retrieved successfully.'
        ]);
    }

    public function store(Request $request, $workspace_id): JsonResponse
    {
        $user = Auth::user();
        $workspace = $user->workspaces()->find($workspace_id);

        if (!$workspace) {
            return response()->json(['success' => false, 'message' => 'Workspace not found or access denied.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|string|in:Low,Medium,High',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation Error.', 'errors' => $validator->errors()], 422);
        }

        $task = Task::create([
            'workspace_id' => $workspace->id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority ?? 'Medium',
            'due_date' => $request->due_date,
            'created_by' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'data' => new TaskResource($task),
            'message' => 'Task created successfully.'
        ]);
    }

    public function show($id): JsonResponse
    {
        $user = Auth::user();
        $task = Task::with(['creator', 'assignees', 'workspace'])->find($id);

        if (!$task || !$user->workspaces()->where('workspaces.id', $task->workspace_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Task not found or access denied.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new TaskResource($task),
            'message' => 'Task retrieved successfully.'
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        $task = Task::find($id);

        if (!$task || !$user->workspaces()->where('workspaces.id', $task->workspace_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Task not found or access denied.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:To Do,In Progress,In Review,Done',
            'priority' => 'nullable|string|in:Low,Medium,High',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation Error.', 'errors' => $validator->errors()], 422);
        }

        $task->update($request->only(['title', 'description', 'status', 'priority', 'due_date']));

        return response()->json([
            'success' => true,
            'data' => new TaskResource($task),
            'message' => 'Task updated successfully.'
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $user = Auth::user();
        $task = Task::find($id);

        if (!$task || !$user->workspaces()->where('workspaces.id', $task->workspace_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Task not found or access denied.'], 404);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.'
        ]);
    }

    public function assignUsers(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        $task = Task::find($id);

        if (!$task || !$user->workspaces()->where('workspaces.id', $task->workspace_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Task not found or access denied.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation Error.', 'errors' => $validator->errors()], 422);
        }

        $workspaceUserIds = $task->workspace->users()->pluck('users.id')->toArray();
        foreach ($request->user_ids as $assignedId) {
            if (!in_array($assignedId, $workspaceUserIds)) {
                return response()->json(['success' => false, 'message' => "User with ID $assignedId does not belong to this workspace."], 400);
            }
        }

        $task->assignees()->sync($request->user_ids);

        return response()->json([
            'success' => true,
            'data' => new TaskResource($task->load('assignees')),
            'message' => 'Users assigned to task successfully.'
        ]);
    }
}
