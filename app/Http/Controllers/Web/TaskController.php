<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Workspace;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class TaskController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }
    public function create($workspace_id)
    {
        $workspace = Auth::user()->workspaces()->with('users')->findOrFail($workspace_id);
        
        // Role check
        if ($workspace->pivot->role === 'Member') {
            return redirect()->route('workspaces.show', $workspace->id)
                ->with('error', 'Access Denied: Only Managers can deploy new objectives.');
        }

        $members = $workspace->users;
        $tasks = $workspace->tasks()->where('status', '!=', 'Done')->get();
        
        return view('tasks.create', compact('workspace', 'members', 'tasks'));
    }

    public function store(Request $request, $workspace_id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($workspace_id);

        // Role check
        if ($workspace->pivot->role === 'Member') {
            return redirect()->route('workspaces.show', $workspace->id)
                ->with('error', 'Access Denied: Only Managers can deploy new objectives.');
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['nullable', 'in:Low,Medium,High'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'started_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'depends_on' => ['nullable', 'exists:tasks,id'],
        ]);

        $priority = $request->priority ?: 'Medium'; // Default to medium, AI will override

        $task = $workspace->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $priority,
            'status' => 'To Do',
            'created_by' => Auth::id(),
            'assigned_to' => $request->assigned_to,
            'started_at' => $request->started_at,
            'due_at' => $request->due_at,
            'depends_on' => $request->depends_on,
        ]);

        if (!$request->priority) {
            \App\Jobs\PredictTaskPriorityJob::dispatch($task->id);
        }

        // Auto-assign the primary assignee to the assignees pivot table
        if ($request->assigned_to) {
            $task->assignees()->attach($request->assigned_to);
            $assigneeUser = \App\Models\User::find($request->assigned_to);
            if ($assigneeUser && $assigneeUser->id !== Auth::id()) {
                $assigneeUser->notify(new \App\Notifications\ObjectiveAssigned($task));
            }
        }

        $workspace->logActivity(
            'objective_created',
            "New objective defined: {$task->title}",
            ['task_id' => $task->id]
        );

        return redirect()->route('workspaces.show', $workspace->id)->with('success', 'Objective deployed and scheduled.');
    }

    public function show(Request $request, $id)
    {
        $task = Task::with(['subTasks', 'attachments.creator', 'assignees', 'creator', 'comments.user'])->findOrFail($id);
        
        // Base Authorization: User must belong to the workspace
        $user = Auth::user();
        $workspace = $user->workspaces()->where('workspaces.id', $task->workspace_id)->withPivot('role')->first();
        
        if (!$workspace) {
            abort(403, 'Tactical Denial: You are not authorized to access this ecosystem.');
        }

        // Deep Authorization: Members can only see their assigned objectives
        if ($workspace->pivot->role === 'Member') {
            $isAssigned = ($task->assigned_to === $user->id) || $task->assignees->contains($user->id);
            
            if (!$isAssigned) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['error' => 'Mission Restricted: This objective is outside your current assignment scope.'], 403);
                }
                return redirect()->route('workspaces.show', $workspace->id)
                    ->with('error', 'Mission Restricted: This objective is outside your current assignment scope.');
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($task);
        }

        $members = $workspace->users()->get();
        return view('tasks.show', compact('task', 'workspace', 'members'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $workspace = Auth::user()->workspaces()->where('workspaces.id', $task->workspace_id)->first();
        
        if (!$workspace) {
            abort(403, 'Tactical Denial: You are not authorized to access this ecosystem.');
        }

        // Role check
        if ($workspace->pivot->role === 'Member') {
            $isAssigned = ($task->assigned_to === Auth::id()) || $task->assignees->contains(Auth::id());
            if (!$isAssigned) {
                return back()->with('error', 'Mission Restricted: This objective is outside your current assignment scope.');
            }
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['nullable', 'in:Low,Medium,High'],
            'started_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date', 'after_or_equal:started_at'],
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'started_at' => $request->started_at,
            'due_at' => $request->due_at,
        ]);

        $workspace->logActivity(
            'objective_updated',
            "Objective updated: {$task->title}",
            ['task_id' => $task->id]
        );

        return back()->with('success', 'Objective updated successfully.');
    }

    public function storeSubtask(Request $request, $id)
    {
        $parentTask = Task::findOrFail($id);
        $workspace = Auth::user()->workspaces()->findOrFail($parentTask->workspace_id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $subTask = $parentTask->subTasks()->create([
            'workspace_id' => $parentTask->workspace_id,
            'title' => $request->title,
            'status' => 'To Do',
            'priority' => 'Medium', // Default for sub-tasks
            'created_by' => Auth::id(),
        ]);

        $workspace->logActivity(
            'subtask_created',
            "Checkpoint created: {$subTask->title}",
            ['task_id' => $parentTask->id, 'subtask_id' => $subTask->id]
        );

        return response()->json($subTask);
    }

    public function storeAttachment(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        $request->validate([
            'type' => ['required', 'in:link,file'],
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required_if:type,link', 'nullable', 'url'],
            'file' => ['required_if:type,file', 'nullable', 'file', 'max:10240'], // 10MB limit
        ]);

        $pathOrUrl = '';
        if ($request->type === 'link') {
            $pathOrUrl = $request->url;
        } else {
            $userEmail = Auth::user()->email;
            
            // Upload file to microservice
            $file = $request->file('file');
            $uploadRes = Http::withoutVerifying()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->attach(
                    'file', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
                )->post('https://lightslategray-clam-266982.hostingersite.com/api/drive/upload', [
                    'email' => $userEmail,
                    'folder_id' => $task->workspace->drive_folder_id
                ]);

            if ($uploadRes->successful() && $uploadRes->json('status') === 'success') {
                $fileId = $uploadRes->json('data.file_id');
                $pathOrUrl = 'drive:' . $fileId;
            } else {
                \Illuminate\Support\Facades\Log::error('Microservice Upload Error: ' . $uploadRes->body());
                return response()->json(['message' => 'Cloud sync failed: File rejection.'], 500);
            }
        }

        $attachment = $task->attachments()->create([
            'type' => $request->type,
            'label' => $request->label,
            'path_or_url' => $pathOrUrl,
            'created_by' => Auth::id(),
        ]);

        $task->workspace->logActivity(
            'asset_added',
            "New asset infiltrated: {$attachment->label} ({$attachment->type})",
            ['task_id' => $task->id, 'attachment_id' => $attachment->id]
        );

        return response()->json($attachment->load('creator'));
    }

    public function downloadAttachment($id)
    {
        $attachment = \App\Models\TaskAttachment::findOrFail($id);
        
        $workspace = Auth::user()->workspaces()->where('workspaces.id', $attachment->task->workspace_id)->first();
        if (!$workspace) abort(403);
        
        if ($attachment->type === 'link') {
            return redirect($attachment->path_or_url);
        }
        
        if (str_starts_with($attachment->path_or_url, 'drive:')) {
            $fileId = substr($attachment->path_or_url, 6);
            $url = "https://lightslategray-clam-266982.hostingersite.com/api/drive/download/" . $fileId;
            
            $response = Http::withoutVerifying()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get($url);
                
            if ($response->successful()) {
                return response($response->body())
                    ->header('Content-Type', $response->header('Content-Type') ?: 'application/octet-stream')
                    ->header('Content-Disposition', $response->header('Content-Disposition') ?: 'attachment; filename="' . $attachment->label . '"');
            }
            
            return back()->with('error', 'Failed to retrieve file from cloud storage.');
        }
        
        return response()->download(storage_path('app/public/' . $attachment->path_or_url));
    }

    public function updateAssignees(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $task->assignees()->sync($request->user_ids);

        $users = \App\Models\User::whereIn('id', $request->user_ids)
            ->where('id', '!=', Auth::id())
            ->get();
            
        foreach ($users as $user) {
            $user->notify(new \App\Notifications\ObjectiveAssigned($task));
        }

        return response()->json(['message' => 'Assignments updated.']);
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        // Verify user has access to task's workspace
        $workspace = Auth::user()->workspaces()->where('workspaces.id', $task->workspace_id)->first();
        if (!$workspace) {
            abort(403);
        }

        // Permission check: Only assigned user OR a Manager can update status
        $isAssigned = $task->assigned_to === Auth::id();
        $isManager = $workspace->pivot->role === 'Manager';

        if (!$isAssigned && !$isManager) {
            return back()->with('error', 'Operational Security: You are not authorized to update this objective status.');
        }

        $request->validate([
            'status' => ['required', 'in:To Do,In Progress,Done'],
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $request->status]);

        if ($oldStatus !== $request->status) {
            broadcast(new \App\Events\TaskStatusUpdated($task, $oldStatus, $request->status))->toOthers();
        }

        $type = $task->parent_id ? 'subtask_updated' : 'status_updated';
        $label = $task->parent_id ? 'Checkpoint' : 'Objective';

        $workspace->logActivity(
            $type,
            "{$label} status shifted to '{$request->status}' for: {$task->title}",
            ['task_id' => $task->id, 'new_status' => $request->status]
        );

        return back()->with('success', 'Operational status updated.');
    }

    public function storeComment(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Verify user has access to task's workspace
        $workspace = Auth::user()->workspaces()->where('workspaces.id', $task->workspace_id)->first();
        if (!$workspace) {
            abort(403);
        }

        $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment = \App\Models\TaskComment::create([
            'task_id' => $id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        broadcast(new \App\Events\TaskCommentAdded($comment))->toOthers();

        return response()->json($comment->load('user'));
    }

    public function destroy($id)
    {
        $task = \App\Models\Task::findOrFail($id);
        $workspace = Auth::user()->workspaces()->findOrFail($task->workspace_id);

        // Role check
        if ($workspace->pivot->role === 'Member') {
            return back()->with('error', 'Operational security: Only Managers can decommission objectives.');
        }

        $task->delete();

        return redirect()->route('workspaces.show', $workspace->id)->with('success', 'Objective decommissioned.');
    }
}
