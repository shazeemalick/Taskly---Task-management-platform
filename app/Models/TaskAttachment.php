<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAttachment extends Model
{
    protected $fillable = [
        'task_id',
        'type',
        'label',
        'path_or_url',
        'created_by',
    ];

    /**
     * Get the task that owns the attachment.
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user who created the attachment.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
