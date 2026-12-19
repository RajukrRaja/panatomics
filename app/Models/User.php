<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable implements \Illuminate\Contracts\Auth\MustVerifyEmail
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Database Configuration
    |--------------------------------------------------------------------------
    */


    protected $table = 'users';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'company_website',
        'avatar',
        'bio',
        'password',
        'role',
        'status',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden Attributes
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Projects Owned By User
    |--------------------------------------------------------------------------
    */

    public function ownedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Project Memberships
    |--------------------------------------------------------------------------
    */

    public function projectMemberships(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Projects Joined By User
    |--------------------------------------------------------------------------
    */

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_members',
            'user_id',
            'project_id'
        )
        ->withPivot([
            'role',
            'permissions',
            'added_by',
            'joined_at',
            'left_at',
        ])
        ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Active Project Memberships
    |--------------------------------------------------------------------------
    */

    public function activeProjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_members',
            'user_id',
            'project_id'
        )
        ->wherePivotNull('left_at')
        ->withPivot([
            'role',
            'permissions',
            'added_by',
            'joined_at',
            'left_at',
        ])
        ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Project Tasks Assigned To User
    |--------------------------------------------------------------------------
    */

    public function assignedProjectTasks(): HasMany
    {
        return $this->hasMany(
            ProjectTask::class,
            'assigned_to'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Tasks Created By User
    |--------------------------------------------------------------------------
    */

    public function createdProjectTasks(): HasMany
    {
        return $this->hasMany(
            ProjectTask::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Scopes Created By User
    |--------------------------------------------------------------------------
    */

    public function createdProjectScopes(): HasMany
    {
        return $this->hasMany(
            ProjectScope::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Scopes Approved By User
    |--------------------------------------------------------------------------
    */

    public function approvedProjectScopes(): HasMany
    {
        return $this->hasMany(
            ProjectScope::class,
            'approved_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Milestones Created By User
    |--------------------------------------------------------------------------
    */

    public function createdProjectMilestones(): HasMany
    {
        return $this->hasMany(
            ProjectMilestone::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Deliverables Accepted By User
    |--------------------------------------------------------------------------
    */

    public function acceptedProjectDeliverables(): HasMany
    {
        return $this->hasMany(
            ProjectDeliverable::class,
            'accepted_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Risks Owned By User
    |--------------------------------------------------------------------------
    */

    public function ownedProjectRisks(): HasMany
    {
        return $this->hasMany(
            ProjectRisk::class,
            'owner_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Changes Requested By User
    |--------------------------------------------------------------------------
    */

    public function requestedProjectScopeChanges(): HasMany
    {
        return $this->hasMany(
            ProjectScopeChange::class,
            'requested_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Changes Reviewed By User
    |--------------------------------------------------------------------------
    */

    public function reviewedProjectScopeChanges(): HasMany
    {
        return $this->hasMany(
            ProjectScopeChange::class,
            'reviewed_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Attachments Uploaded By User
    |--------------------------------------------------------------------------
    */

    public function projectAttachments(): HasMany
    {
        return $this->hasMany(
            ProjectAttachment::class,
            'uploaded_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Comments Written By User
    |--------------------------------------------------------------------------
    */

    public function projectComments(): HasMany
    {
        return $this->hasMany(
            ProjectComment::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Activities Performed By User
    |--------------------------------------------------------------------------
    */

    public function projectActivities(): HasMany
    {
        return $this->hasMany(
            ProjectActivity::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Memberships Added By User
    |--------------------------------------------------------------------------
    */

    public function addedProjectMembers(): HasMany
    {
        return $this->hasMany(
            ProjectMember::class,
            'added_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Project Attachments / Tasks Helper Queries
    |--------------------------------------------------------------------------
    */

    public function getPendingProjectTasksCountAttribute(): int
    {
        return $this->assignedProjectTasks()
            ->whereNotIn('status', [
                'completed',
                'cancelled',
            ])
            ->count();
    }
}
