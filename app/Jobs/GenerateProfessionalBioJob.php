<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateProfessionalBioJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(GeminiService $gemini): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            return;
        }

        try {
            $bio = $gemini->generateProfessionalBio(
                $user->name,
                $user->role,
                $user->industry,
                $user->skills
            );

            $user->update(['bio' => $bio]);

        } catch (\Exception $e) {
            Log::error('GenerateProfessionalBioJob failed: ' . $e->getMessage());
        }
    }
}
