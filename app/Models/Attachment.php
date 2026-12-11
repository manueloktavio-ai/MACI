<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attachment extends Model
{
    protected $fillable = ['project_id', 'title', 'file_url', 'notes'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}