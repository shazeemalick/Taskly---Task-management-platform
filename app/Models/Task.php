<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'workspace_id',
        'parent_id',
        'title',
        'description',
        'status',
        'priority',
        'created_by',
        'assigned_to',
        'started_at',
        'due_at',
        'depends_on',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'due_at' => 'datetime',
    ];

    /**
     * Calculate temporal progress based on days elapsed vs total days.
     */
    public function getTimeProgressAttribute()
    {
        if (!$this->due_at) return null;
        
        $start = $this->started_at ?? $this->created_at;
        $total = $start->diffInMinutes($this->due_at);
        
        if ($total <= 0) return 100;

        $elapsed = $start->diffInMinutes(now());
        $progress = ($elapsed / $total) * 100;

        return min(max($progress, 0), 100);
    }

    /**
     * Get the workspace that the task belongs to.
     */
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    /**
     * Get the user who created the task.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the primary user assigned to the task (Legacy).
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get all users assigned to the task.
     */
    public function assignees()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get the task this task depends on (Dependency).
     */
    public function parentTask()
    {
        return $this->belongsTo(Task::class, 'depends_on');
    }

    /**
     * Get the logical parent of this task (Sub-task).
     */
    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    /**
     * Get the sub-tasks for this task.
     */
    public function subTasks()
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

    /**
     * Get the attachments for this task.
     */
    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    /**
     * Get the comments for this task.
     */
    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }
}
