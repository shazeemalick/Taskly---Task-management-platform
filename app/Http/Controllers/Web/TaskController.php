<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Workspace;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $priority = $request->priority ?: $this->gemini->predictPriority($request->title, $request->description);

        $workspace->tasks()->create([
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

        return redirect()->route('workspaces.show', $workspace->id)->with('success', 'Objective deployed and scheduled.');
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

        $task->update(['status' => $request->status]);

        return back()->with('success', 'Operational status updated.');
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
