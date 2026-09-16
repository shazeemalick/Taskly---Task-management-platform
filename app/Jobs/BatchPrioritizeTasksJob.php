<?php

namespace App\Jobs;

use App\Models\Workspace;
use App\Models\Task;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BatchPrioritizeTasksJob implements ShouldQueue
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
        $workspace = Workspace::with('tasks')->find($this->workspaceId);

        if (!$workspace) {
            return;
        }

        try {
            $priorities = $gemini->batchPrioritizeTasks(
                $workspace->name,
                $workspace->tasks->toArray()
            );

            if (!empty($priorities) && is_array($priorities)) {
                foreach ($priorities as $taskData) {
                    if (isset($taskData['id']) && isset($taskData['priority'])) {
                        Task::where('id', $taskData['id'])->update(['priority' => $taskData['priority']]);
                    }
                }

                $workspace->logActivity(
                    'batch_prioritization_completed',
                    "AI Batch Prioritization completed. Objective priorities recalibrated.",
                    ['workspace_id' => $workspace->id]
                );
            }

        } catch (\Exception $e) {
            Log::error('BatchPrioritizeTasksJob failed: ' . $e->getMessage());
        }
    }
}
