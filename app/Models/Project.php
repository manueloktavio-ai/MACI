<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'client_name',
        'budget',
        'description',
        'start_date',
        'target_date',
        'deadline',
        'due_date',
        'status',
        'progress',
        'is_completed',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'start_date' => 'date',
            'target_date' => 'date',
            'deadline' => 'date',
            'due_date' => 'date',
            'progress' => 'integer',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function getEffectiveDeadlineAttribute(): ?Carbon
    {
        $raw = $this->deadline ?? $this->target_date ?? $this->due_date;

        return $raw ? Carbon::parse($raw) : null;
    }

    public function getComputedStatusKeyAttribute(): string
    {
        if ($this->is_completed || (int) $this->progress >= 100 || $this->status === 'selesai') {
            return 'selesai';
        }

        $deadline = $this->effective_deadline;
        if ($deadline && $deadline->isPast() && ! $deadline->isToday()) {
            return 'terlambat';
        }

        if ($this->status === 'berjalan' || (int) $this->progress > 0) {
            return 'berjalan';
        }

        return 'rencana';
    }

    public function getComputedStatusLabelAttribute(): string
    {
        return match ($this->computed_status_key) {
            'selesai' => 'Selesai',
            'terlambat' => 'Terlambat',
            'berjalan' => 'Berjalan',
            default => 'Rencana',
        };
    }

    public function getComputedStatusBadgeClassAttribute(): string
    {
        return match ($this->computed_status_key) {
            'selesai' => 'bg-green-lt text-green',
            'terlambat' => 'bg-red text-white',
            'berjalan' => 'bg-blue-lt text-blue',
            default => 'bg-yellow-lt text-yellow',
        };
    }
}