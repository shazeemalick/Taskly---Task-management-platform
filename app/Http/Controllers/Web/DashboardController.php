<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }
    public function index()
    {
        $user = Auth::user();
        
        // Fetch all workspaces user belongs to
        $allWorkspaces = $user->workspaces()
            ->withCount('tasks')
            ->with('tasks')
            ->get();

        // Separate into Owned and Collaborative
        $ownedWorkspaces = $allWorkspaces->where('owner_id', $user->id);
        $collaborativeWorkspaces = $allWorkspaces->where('owner_id', '!=', $user->id);
        
        // Fetch tasks assigned to this user across all workspaces
        $assignedTasks = \App\Models\Task::where('assigned_to', $user->id)
            ->where('status', '!=', 'Done')
            ->with('workspace')
            ->latest()
            ->get();

        $stats = [
            'workspaces_count' => $allWorkspaces->count(),
            'total_tasks' => $allWorkspaces->sum('tasks_count'),
            'assigned_pending' => $assignedTasks->count(),
        ];

        $allTasks = collect();
        foreach($allWorkspaces as $ws) {
            $allTasks = $allTasks->concat($ws->tasks);
        }

        $allTasksData = [
            'To Do' => $allTasks->where('status', 'To Do')->count(),
            'In Progress' => $allTasks->where('status', 'In Progress')->count(),
            'Done' => $allTasks->where('status', 'Done')->count(),
        ];

        return view('dashboard', compact('ownedWorkspaces', 'collaborativeWorkspaces', 'stats', 'assignedTasks', 'allTasksData'));
    }

    public function markNotificationsRead(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Tactical alerts acknowledged.');
    }
}
