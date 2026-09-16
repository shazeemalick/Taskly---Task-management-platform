<?php

namespace App\Notifications;

use App\Models\Workspace;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RiskAssessmentCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $workspace;
    protected $riskType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Workspace $workspace, $riskType = 'System')
    {
        $this->workspace = $workspace;
        $this->riskType = $riskType;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'risk_assessment_completed',
            'title' => 'Intelligence Sync Complete',
            'message' => "Risk Assessment for {$this->workspace->name} finalized. Max Alert: {$this->riskType}",
            'workspace_id' => $this->workspace->id,
        ];
    }
}
