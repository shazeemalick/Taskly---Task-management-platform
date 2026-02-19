<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }
    public function create()
    {
        return view('workspaces.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'started_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:started_at'],
        ]);

        $user = Auth::user();

        $workspace = Workspace::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'description' => $request->description,
            'owner_id' => $user->id,
            'started_at' => $request->started_at,
            'ends_at' => $request->ends_at,
        ]);

        // Attach user as manager
        $workspace->users()->attach($user->id, ['role' => 'Manager']);

        return redirect()->route('dashboard')->with('success', 'Ecosystem initialized successfully!');
    }

    public function update(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);

        // Role check
        if ($workspace->pivot->role === 'Member') {
            return back()->with('error', 'Operational security: Only Managers can update strategic boundaries.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'welcome_note' => ['nullable', 'string', 'max:2000'],
            'started_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:started_at'],
        ]);

        $workspace->update([
            'name' => $request->name,
            'description' => $request->description,
            'welcome_note' => $request->welcome_note,
            'started_at' => $request->started_at,
            'ends_at' => $request->ends_at,
        ]);

        return back()->with('success', 'Ecosystem parameters updated.');
    }

    public function show($id)
    {
        $workspace = Auth::user()->workspaces()->withCount('tasks')->findOrFail($id);
        $tasks = $workspace->tasks()
            ->with(['creator', 'assignee', 'parentTask'])
            ->latest()
            ->get();
        $invites = $workspace->invites()->latest()->get();
        $members = $workspace->users()->get();
        
        $aiInsight = $this->gemini->summarizeWorkspace($workspace->name, $tasks->toArray());

        return view('workspaces.show', compact('workspace', 'tasks', 'invites', 'aiInsight', 'members'));
    }

    public function inviteMember(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        // Only managers/owners can invite
        $membership = $workspace->users()->where('user_id', Auth::id())->first();
        if ($membership->pivot->role === 'Member') {
            return back()->with('error', 'Operational security: Only Managers can invite new assets.');
        }

        $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:Member,Manager'],
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user) {
            if ($workspace->users()->where('user_id', $user->id)->exists()) {
                return back()->with('info', 'This asset is already deployed in this ecosystem.');
            }
            $workspace->users()->attach($user->id, ['role' => $request->role]);
            return back()->with('success', "Target asset '{$user->name}' added to ecosystem.");
        }

        // Generate invite link for non-existent users
        $invite = $workspace->invites()->create([
            'token' => Str::random(32),
            'role' => $request->role,
            'expires_at' => now()->addDays(7),
        ]);

        return back()->with('success', "Registration vector generated for '{$request->email}': " . route('workspaces.join', ['token' => $invite->token]));
    }

    public function invite(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        // Only managers/owners can invite
        $membership = $workspace->users()->where('user_id', Auth::id())->first();
        if ($membership->pivot->role === 'Member') {
            return back()->with('error', 'Only Managers can initiate invitations.');
        }

        $invite = $workspace->invites()->create([
            'token' => Str::random(32),
            'role' => $request->role ?? 'Member',
            'expires_at' => now()->addDays(7),
        ]);

        return back()->with('success', 'Invitation link generated: ' . route('workspaces.join', ['token' => $invite->token]));
    }

    public function join(Request $request)
    {
        $invite = \App\Models\WorkspaceInvite::where('token', $request->token)->firstOrFail();

        if ($invite->expires_at && $invite->expires_at < now()) {
            return redirect()->route('dashboard')->with('error', 'This invitation has expired.');
        }

        $user = Auth::user();

        if ($invite->workspace->users()->where('user_id', $user->id)->exists()) {
            return redirect()->route('dashboard')->with('info', 'You are already a member of this ecosystem.');
        }

        $invite->workspace->users()->attach($user->id, ['role' => $invite->role]);

        return redirect()->route('workspaces.show', $invite->workspace_id)
            ->with('success', 'Welcome to the ' . $invite->workspace->name . ' ecosystem!');
    }

    public function optimizePriorities($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        // Role check
        if ($workspace->pivot->role === 'Member') {
            return back()->with('error', 'Operational security: Only Managers can optimize the strategic workflow.');
        }

        $tasks = $workspace->tasks;

        if ($tasks->isEmpty()) {
            return back()->with('info', 'No objectives found to optimize.');
        }

        $priorities = $this->gemini->batchPrioritizeTasks($workspace->name, $tasks->toArray());

        if (empty($priorities)) {
            return back()->with('error', 'AI was unable to coordinate priorities at this time.');
        }

        foreach ($priorities as $taskId => $priority) {
            $task = $workspace->tasks()->find($taskId);
            if ($task && in_array($priority, ['Low', 'Medium', 'High'])) {
                $task->update(['priority' => $priority]);
            }
        }

        return back()->with('success', 'Workflow optimized by Gemini AI Intelligence.');
    }

    public function assessRisk($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $tasks = $workspace->tasks()->get();

        $assessment = $this->gemini->analyzeRiskAssessment(
            $workspace->name,
            $workspace->description,
            $tasks->toArray()
        );

        return response()->json($assessment);
    }
}
