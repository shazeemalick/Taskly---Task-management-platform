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

        // Create folder in CloudDrive Microservice
        $folderRes = \Illuminate\Support\Facades\Http::withoutVerifying()
            ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->post('https://lightslategray-clam-266982.hostingersite.com/api/drive/folders', [
                'email' => $user->email,
                'folder_name' => $workspace->name
            ]);

        if ($folderRes->successful() && $folderRes->json('status') === 'success') {
            $workspace->update([
                'drive_folder_id' => $folderRes->json('data.folder_id')
            ]);
        } else {
            \Illuminate\Support\Facades\Log::error('Microservice Folder Error: ' . $folderRes->body());
        }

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
            ->whereNull('parent_id')
            ->with(['creator', 'assignee', 'parentTask'])
            ->latest()
            ->get();
        $invites = $workspace->invites()->latest()->get();
        $members = $workspace->users()->get();
        $activities = $workspace->activities()->with('user')->take(20)->get();
        
        $aiInsight = $this->gemini->summarizeWorkspace($workspace->name, $tasks->toArray());

        return view('workspaces.show', compact('workspace', 'tasks', 'invites', 'aiInsight', 'members', 'activities'));
    }

    public function calendar($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $tasks = $workspace->tasks()->whereNull('parent_id')->get();
        return view('workspaces.calendar', compact('workspace', 'tasks'));
    }

    public function gantt($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $tasks = $workspace->tasks()->whereNull('parent_id')->get();
        return view('workspaces.gantt', compact('workspace', 'tasks'));
    }

    public function personnel($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        // Role check - restrict from tactical members (role 'Member')
        if ($workspace->pivot->role === 'Member') {
            return redirect()->route('workspaces.show', $workspace->id)
                ->with('error', 'Operational security: Only Managers and Owners can access the personnel report.');
        }

        $members = $workspace->users()->get();
        $activities = $workspace->activities()->with('user')->latest()->take(50)->get();
        return view('workspaces.personnel', compact('workspace', 'members', 'activities'));
    }

    public function settings($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        return view('workspaces.settings', compact('workspace'));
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
            $user->notify(new \App\Notifications\WorkspaceInvited($workspace, $request->role));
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

        \App\Jobs\BatchPrioritizeTasksJob::dispatch($workspace->id);

        return back()->with('success', 'Batch Prioritization Initiated. AI is analyzing the workflow in the background.');
    }

    public function assessRisk(\Illuminate\Http\Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $isOwner = $workspace->owner_id === Auth::id();

        if ($request->has('refresh') && $isOwner) {
            $gemini = app(\App\Services\GeminiService::class);
            $assessment = $gemini->analyzeRiskAssessment(
                $workspace->name,
                $workspace->description,
                $workspace->tasks->toArray(),
                $workspace->users->toArray()
            );

            $workspace->update([
                'last_risk_assessment_at' => now(),
                'last_risk_assessment_result' => $assessment,
            ]);

            return response()->json(['success' => true]);
        }

        // Check if assessed today
        if ($workspace->last_risk_assessment_at && $workspace->last_risk_assessment_at->isToday()) {
            return response()->json($workspace->last_risk_assessment_result);
        }

        return response()->json(['message' => 'No recent assessment available.']);
    }

    public function riskAssessment($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $riskData = $workspace->last_risk_assessment_result;
        return view('workspaces.risk-assessment', compact('workspace', 'riskData'));
    }

    public function suggestTemplates($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        $suggestions = $this->gemini->generateWorkflowTemplates(
            $workspace->name,
            $workspace->description
        );

        return response()->json($suggestions);
    }

    public function adoptTemplate(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|string|in:Low,Medium,High',
        ]);

        $task = $workspace->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'To Do',
            'priority' => $validated['priority'] ?? 'Medium',
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }

    public function adoptBatchTemplates(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        
        $validated = $request->validate([
            'templates' => 'required|array',
            'templates.*.title' => 'required|string|max:255',
            'templates.*.description' => 'nullable|string',
            'templates.*.priority' => 'nullable|string|in:Low,Medium,High',
        ]);

        foreach ($validated['templates'] as $temp) {
            $workspace->tasks()->create([
                'title' => $temp['title'],
                'description' => $temp['description'],
                'status' => 'To Do',
                'priority' => $temp['priority'] ?? 'Medium',
                'created_by' => Auth::id(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function createTacticalObjective($id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        return view('workspaces.tactical-create', compact('workspace'));
    }

    public function generateTacticalObjectives(Request $request, $id)
    {
        $workspace = Auth::user()->workspaces()->findOrFail($id);
        $count = (int) $request->input('count', 3);
        $instruction = $request->input('instruction', null);
        $tasks = $workspace->tasks()->get()->toArray();
        
        $suggestions = $this->gemini->generateCustomTacticalObjectives(
            $workspace->name,
            $workspace->description,
            $tasks,
            $count,
            $instruction
        );

        return response()->json($suggestions);
    }
}
