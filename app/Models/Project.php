<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_code',
        'name',
        'slug',
        'client_name',
        'client_email',
        'description',
        'project_type',
        'owner_id',
        'budget',
        'currency',
        'start_date',
        'planned_end_date',
        'actual_end_date',
        'progress',
        'priority',
        'status',
        'visibility',
        'settings',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'progress' => 'integer',
            'settings' => 'array',
            'start_date' => 'date',
            'planned_end_date' => 'date',
            'actual_end_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function scopes(): HasMany
    {
        return $this->hasMany(ProjectScope::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function memberUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'project_members',
            'project_id',
            'user_id'
        )->withPivot([
            'role',
            'permissions',
            'added_by',
            'joined_at',
            'left_at',
        ])->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function deliverables(): HasMany
    {
        return $this->hasMany(ProjectDeliverable::class);
    }

    public function risks(): HasMany
    {
        return $this->hasMany(ProjectRisk::class);
    }

    public function scopeChanges(): HasMany
    {
        return $this->hasMany(ProjectScopeChange::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ProjectAttachment::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ProjectComment::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ProjectActivity::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->planned_end_date !== null
            && $this->planned_end_date->isPast()
            && !in_array($this->status, [
                'completed', 'cancelled', 'archived',
            ], true);
    }
}
