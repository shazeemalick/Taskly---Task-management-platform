<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'professional_title' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:50'],
            'experience_level' => ['nullable', 'string', 'in:Junior,Mid,Senior,Executive,Individual Contributor'],
        ]);

        $user->update([
            'professional_title' => $request->professional_title,
            'bio' => $request->bio,
            'skills' => $request->skills,
            'experience_level' => $request->experience_level,
        ]);

        return back()->with('success', 'Professional identity updated successfully.');
    }

    public function generateBio(Request $request)
    {
        $user = Auth::user();
        
        \App\Jobs\GenerateProfessionalBioJob::dispatch($user->id);

        return response()->json(['bio' => 'Bio generation initiated... Please refresh the page in a few moments.']);
    }
}
