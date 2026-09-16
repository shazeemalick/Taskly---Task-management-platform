<?php

namespace App\Jobs;

use App\Models\Task;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PredictTaskPriorityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $taskId;

    /**
     * Create a new job instance.
     */
    public function __construct($taskId)
    {
        $this->taskId = $taskId;
    }

    /**
     * Execute the job.
     */
    public function handle(GeminiService $gemini): void
    {
        $task = Task::find($this->taskId);

        if (!$task) {
            return;
        }

        try {
            $priority = $gemini->predictPriority($task->title, $task->description);
            $task->update(['priority' => $priority]);
            
            // Log activity or broadcast event here
            $workspace = $task->workspace;
            if ($workspace) {
                $workspace->logActivity(
                    'ai_priority_predicted',
                    "AI predicted priority '{$priority}' for: {$task->title}",
                    ['task_id' => $task->id, 'priority' => $priority]
                );
            }
        } catch (\Exception $e) {
            Log::error('PredictTaskPriorityJob failed: ' . $e->getMessage());
        }
    }
}
