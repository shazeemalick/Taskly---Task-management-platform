<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Http\Resources\WorkspaceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $workspaces = $user->workspaces()->with('owner')->get();
        
        return response()->json([
            'success' => true,
            'data' => WorkspaceResource::collection($workspaces),
            'message' => 'Workspaces retrieved successfully.'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation Error.', 'errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        
        $workspace = Workspace::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'description' => $request->description,
            'owner_id' => $user->id,
        ]);

        $workspace->users()->attach($user->id, ['role' => 'Manager']);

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

        return response()->json([
            'success' => true,
            'data' => new WorkspaceResource($workspace),
            'message' => 'Workspace created successfully.'
        ]);
    }

    public function show($id): JsonResponse
    {
        $user = Auth::user();
        $workspace = $user->workspaces()->with('owner')->find($id);

        if (is_null($workspace)) {
            return response()->json(['success' => false, 'message' => 'Workspace not found or access denied.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new WorkspaceResource($workspace),
            'message' => 'Workspace retrieved successfully.'
        ]);
    }

    public function createInvite(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json(['success' => false, 'message' => 'Workspace not found.'], 404);
        }

        $member = $workspace->users()->where('user_id', $user->id)->first();
        if (!$member || $member->pivot->role !== 'Manager') {
            return response()->json(['success' => false, 'message' => 'Unauthorised. Only Managers can create invites.'], 403);
        }

        $invite = \App\Models\WorkspaceInvite::create([
            'workspace_id' => $workspace->id,
            'token' => Str::random(32),
            'role' => $request->role ?? 'Member',
            'expires_at' => $request->expires_at,
        ]);

        return response()->json([
            'success' => true,
            'data' => ['token' => $invite->token],
            'message' => 'Invite created successfully.'
        ]);
    }

    public function join(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation Error.', 'errors' => $validator->errors()], 422);
        }

        $invite = \App\Models\WorkspaceInvite::where('token', $request->token)->first();

        if (!$invite) {
            return response()->json(['success' => false, 'message' => 'Invalid invite token.'], 404);
        }

        if ($invite->expires_at && $invite->expires_at < now()) {
            return response()->json(['success' => false, 'message' => 'Invite token has expired.'], 410);
        }

        $user = Auth::user();

        if ($invite->workspace->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'You are already a member of this workspace.'], 400);
        }

        $invite->workspace->users()->attach($user->id, ['role' => $invite->role]);

        return response()->json([
            'success' => true,
            'data' => new WorkspaceResource($invite->workspace),
            'message' => 'Joined workspace successfully.'
        ]);
    }
}
