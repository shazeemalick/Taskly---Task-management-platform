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
        $workspaces = $user->workspaces()->withCount('tasks')->with('tasks')->get();
        
        // Fetch tasks assigned to this user across all workspaces
        $assignedTasks = \App\Models\Task::where('assigned_to', $user->id)
            ->where('status', '!=', 'Done')
            ->with('workspace')
            ->latest()
            ->get();

        $stats = [
            'workspaces_count' => $workspaces->count(),
            'total_tasks' => $workspaces->sum('tasks_count'),
            'assigned_pending' => $assignedTasks->count(),
        ];

        return view('dashboard', compact('workspaces', 'stats', 'assignedTasks'));
    }
}
