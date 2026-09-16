<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'owner_id',
        'started_at',
        'ends_at',
        'welcome_note',
        'last_risk_assessment_at',
        'last_risk_assessment_result',
        'drive_folder_id',
    ];

    protected $casts = [
        'last_risk_assessment_at' => 'datetime',
        'last_risk_assessment_result' => 'array',
    ];

    /**
     * Get the owner of the workspace.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the users assigned to the workspace.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'workspace_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get the invitations for the workspace.
     */
    public function invites()
    {
        return $this->hasMany(WorkspaceInvite::class);
    }

    /**
     * Get the tasks for the workspace.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the activity history for the workspace.
     */
    public function activities()
    {
        return $this->hasMany(WorkspaceActivity::class)->latest();
    }

    /**
     * Log a tactical activity within the workspace.
     */
    public function logActivity($type, $description, $metadata = null)
    {
        return $this->activities()->create([
            'user_id' => auth()->id(),
            'type' => $type,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
