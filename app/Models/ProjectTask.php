<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProjectTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'parent_task_id',
        'task_code',
        'title',
        'description',
        'assigned_to',
        'created_by',
        'type',
        'priority',
        'status',
        'progress',
        'estimated_hours',
        'actual_hours',
        'start_date',
        'due_date',
        'started_at',
        'completed_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'estimated_hours' => 'decimal:2',
            'actual_hours' => 'decimal:2',
            'start_date' => 'date',
            'due_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function parentTask(): BelongsTo
    {
        return $this->belongsTo(
            ProjectTask::class,
            'parent_task_id'
        );
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(
            ProjectTask::class,
            'parent_task_id'
        );
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dependencies(): HasMany
    {
        return $this->hasMany(
            ProjectTaskDependency::class,
            'task_id'
        );
    }

    public function dependentOnTasks(): BelongsToMany
    {
        return $this->belongsToMany(
            ProjectTask::class,
            'project_task_dependencies',
            'task_id',
            'depends_on_task_id'
        )->withPivot('dependency_type')->withTimestamps();
    }

    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(
            ProjectTask::class,
            'project_task_dependencies',
            'depends_on_task_id',
            'task_id'
        )->withPivot('dependency_type')->withTimestamps();
    }

    public function outgoingDependencies(): HasMany
    {
        return $this->hasMany(
            ProjectTaskDependency::class,
            'depends_on_task_id'
        );
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ProjectAttachment::class, 'task_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ProjectComment::class, 'task_id');
    }
}
