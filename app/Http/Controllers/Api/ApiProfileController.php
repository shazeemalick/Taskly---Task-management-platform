<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class ApiProfileController extends Controller
{
    /**
     * Get the authenticated user's professional profile.
     */
    public function show(Request $request)
    {
        $userId = $request->header('X-USER-ID');
        $user = User::findOrFail($userId);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'professional_title' => $user->professional_title,
                'bio' => $user->bio,
                'skills' => $user->skills ?? [],
                'experience_level' => $user->experience_level,
            ]
        ]);
    }

    /**
     * Update professional profile metadata.
     */
    public function update(Request $request)
    {
        $userId = $request->header('X-USER-ID');
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'professional_title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:50',
        ]);

        $user->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Professional profile updated.',
            'data' => $user
        ]);
    }

    /**
     * Forge (Generate) a professional bio using Gemini AI.
     */
    public function forgeBio(Request $request, GeminiService $gemini)
    {
        $userId = $request->header('X-USER-ID');
        $user = User::findOrFail($userId);

        if (!$user->professional_title || empty($user->skills)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Title and Skills required for bio generation.'
            ], 400);
        }

        try {
            \App\Jobs\GenerateProfessionalBioJob::dispatch($user->id);

            return response()->json([
                'status' => 'success',
                'data' => ['bio' => 'Bio generation initiated... Please refresh in a few moments.']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to queue Bio Generation: ' . $e->getMessage()
            ], 500);
        }
    }
}
