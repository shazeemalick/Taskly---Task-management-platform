<?php

namespace App\Jobs;

use App\Models\Workspace;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AssessWorkspaceRiskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $workspaceId;

    /**
     * Create a new job instance.
     */
    public function __construct($workspaceId)
    {
        $this->workspaceId = $workspaceId;
    }

    /**
     * Execute the job.
     */
    public function handle(GeminiService $gemini): void
    {
        $workspace = Workspace::with(['tasks', 'users'])->find($this->workspaceId);

        if (!$workspace) {
            return;
        }

        try {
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

            $workspace->logActivity(
                'risk_assessment_completed',
                "AI Tactical Risk Assessment completed.",
                ['workspace_id' => $workspace->id]
            );

            // Notify workspace members
            $riskType = $assessment['type'] ?? 'System';
            foreach ($workspace->users as $user) {
                $user->notify(new \App\Notifications\RiskAssessmentCompleted($workspace, $riskType));
            }

        } catch (\Exception $e) {
            Log::error('AssessWorkspaceRiskJob failed: ' . $e->getMessage());
        }
    }
}
