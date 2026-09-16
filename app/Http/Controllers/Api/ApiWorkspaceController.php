<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiWorkspaceController extends Controller
{
    /**
     * Get all workspaces for a specific user (passed via user_id).
     * Since we aren't using Sanctum, we rely on a user_id from the Flutter app.
     */
    public function index(Request $request)
    {
        $userId = $request->header('X-USER-ID');
        
        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'User ID required in X-USER-ID header.'
            ], 400);
        }

        $workspaces = Workspace::where('owner_id', $userId)
            ->orWhereHas('users', function($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->withCount('tasks')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $workspaces
        ]);
    }

    /**
     * Show details of a specific workspace.
     */
    public function show(Request $request, $id)
    {
        $userId = $request->header('X-USER-ID');
        $workspace = Workspace::with(['users', 'tasks' => function($query) {
            $query->whereNull('parent_id')->with('assignees');
        }])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $workspace
        ]);
    }

    /**
     * AI Risk Assessment for mobile.
     */
    public function assessRisk(Request $request, $id)
    {
        $userId = $request->header('X-USER-ID');
        $workspace = Workspace::findOrFail($id);

        // Check if assessed today
        if ($workspace->last_risk_assessment_at && $workspace->last_risk_assessment_at->isToday()) {
            return response()->json([
                'status' => 'success',
                'data' => $workspace->last_risk_assessment_result
            ]);
        }

        \App\Jobs\AssessWorkspaceRiskJob::dispatch($workspace->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Risk Assessment Initiated. Results will be available shortly.'
        ]);
    }

    /**
     * AI Priority Optimization for mobile.
     */
    public function optimizePriorities(Request $request, $id)
    {
        $userId = $request->header('X-USER-ID');
        $workspace = Workspace::findOrFail($id);
        
        $tasks = $workspace->tasks;

        if ($tasks->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'No objectives to optimize.'], 400);
        }

        \App\Jobs\BatchPrioritizeTasksJob::dispatch($workspace->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Batch Prioritization Initiated. AI is analyzing the workflow in the background.'
        ]);
    }

    /**
     * Invite asset to ecosystem.
     */
    public function inviteMember(Request $request, $id)
    {
        $userId = $request->header('X-USER-ID');
        $workspace = Workspace::findOrFail($id);

        $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:Member,Manager'],
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user) {
            if ($workspace->users()->where('user_id', $user->id)->exists()) {
                return response()->json(['status' => 'error', 'message' => 'Asset already deployed.'], 400);
            }
            $workspace->users()->attach($user->id, ['role' => $request->role]);
            return response()->json(['status' => 'success', 'message' => "Asset '{$user->name}' added."]);
        }

        return response()->json(['status' => 'error', 'message' => 'User not found.'], 404);
    }

    /**
     * Initialize a new ecosystem from mobile.
     */
    public function store(Request $request)
    {
        $userId = $request->header('X-USER-ID');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $workspace = Workspace::create([
            'name' => $validated['name'],
            'slug' => \Illuminate\Support\Str::slug($validated['name']) . '-' . \Illuminate\Support\Str::random(5),
            'description' => $validated['description'],
            'owner_id' => $userId,
        ]);

        // Attach owner as manager
        $workspace->users()->attach($userId, ['role' => 'Manager']);

        $user = \App\Models\User::find($userId);
        if ($user) {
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
                \Illuminate\Support\Facades\Log::error('Microservice Folder Error (API): ' . $folderRes->body());
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $workspace
        ], 201);
    }
}
