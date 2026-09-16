<?php

namespace App\Notifications;

use App\Models\Workspace;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkspaceInvited extends Notification implements ShouldQueue
{
    use Queueable;

    protected $workspace;
    protected $role;

    /**
     * Create a new notification instance.
     */
    public function __construct(Workspace $workspace, $role)
    {
        $this->workspace = $workspace;
        $this->role = $role;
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
            'type' => 'workspace_invited',
            'title' => 'Ecosystem Deployment',
            'message' => "You have been deployed to Ecosystem: {$this->workspace->name} as {$this->role}",
            'workspace_id' => $this->workspace->id,
        ];
    }
}
