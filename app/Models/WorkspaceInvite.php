<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkspaceInvite extends Model
{
    protected $fillable = [
        'workspace_id',
        'token',
        'role',
        'expires_at',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}
