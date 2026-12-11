<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMember extends Model
{
    protected $fillable = ['project_id', 'member_name', 'role_title'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}