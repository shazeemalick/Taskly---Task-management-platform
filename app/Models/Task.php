<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'workspace_id',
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
     * Get the user assigned to the task.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the task this task depends on.
     */
    public function parentTask()
    {
        return $this->belongsTo(Task::class, 'depends_on');
    }
}
