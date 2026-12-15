
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | WARNING: Existing project data will be deleted.
        |--------------------------------------------------------------------------
        */

        Schema::disableForeignKeyConstraints();

        try {
            $tables = [
                'project_comments',
                'project_activities',
                'project_attachments',
                'project_scope_changes',
                'project_risks',
                'project_deliverables',
                'project_milestones',
                'project_task_dependencies',
                'project_tasks',
                'project_members',
                'project_scopes',
                'projects',
            ];

            foreach ($tables as $table) {
                Schema::dropIfExists($table);
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        /*
        |--------------------------------------------------------------------------
        | 1. Projects
        |--------------------------------------------------------------------------
        */
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code', 40)->unique();
            $table->string('name');
            $table->string('slug')->unique();

            $table->string('client_name')->nullable();
            $table->string('client_email')->nullable();
            $table->text('description')->nullable();
            $table->string('project_type')->nullable();

            $table->foreignId('owner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('budget', 14, 2)->default(0);
            $table->char('currency', 3)->default('INR');

            $table->date('start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_end_date')->nullable();

            $table->unsignedTinyInteger('progress')->default(0);

            $table->enum('priority', [
                'low', 'medium', 'high', 'critical',
            ])->default('medium');

            $table->enum('status', [
                'draft',
                'planning',
                'active',
                'on_hold',
                'completed',
                'cancelled',
                'archived',
            ])->default('draft');

            $table->enum('visibility', [
                'private', 'team', 'organization',
            ])->default('team');

            $table->json('settings')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'priority']);
            $table->index(['owner_id', 'status']);
            $table->index(['start_date', 'planned_end_date']);
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Project Scopes
        |--------------------------------------------------------------------------
        */
        Schema::create('project_scopes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->unsignedInteger('version')->default(1);
            $table->string('title');
            $table->longText('objectives')->nullable();
            $table->longText('in_scope')->nullable();
            $table->longText('out_of_scope')->nullable();
            $table->longText('assumptions')->nullable();
            $table->longText('constraints')->nullable();
            $table->longText('acceptance_criteria')->nullable();

            $table->enum('status', [
                'draft',
                'pending_approval',
                'approved',
                'rejected',
                'superseded',
            ])->default('draft');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'version']);
            $table->index(['project_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Project Members
        |--------------------------------------------------------------------------
        */
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('role', [
                'owner',
                'manager',
                'developer',
                'designer',
                'tester',
                'viewer',
                'member',
            ])->default('member');

            $table->json('permissions')->nullable();

            $table->foreignId('added_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
            $table->index(['user_id', 'role']);
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Project Tasks
        |--------------------------------------------------------------------------
        */
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('parent_task_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->string('task_code', 50);
            $table->string('title');
            $table->longText('description')->nullable();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('type', [
                'task', 'bug', 'feature', 'improvement',
            ])->default('task');

            $table->enum('priority', [
                'low', 'medium', 'high', 'critical',
            ])->default('medium');

            $table->enum('status', [
                'backlog',
                'todo',
                'in_progress',
                'in_review',
                'blocked',
                'completed',
                'cancelled',
            ])->default('todo');

            $table->unsignedTinyInteger('progress')->default(0);
            $table->decimal('estimated_hours', 8, 2)->default(0);
            $table->decimal('actual_hours', 8, 2)->default(0);

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_id', 'task_code']);
            $table->index(['project_id', 'status']);
            $table->index(['assigned_to', 'status']);
            $table->index(['priority', 'due_date']);
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Task Dependencies
        |--------------------------------------------------------------------------
        */
        Schema::create(
            'project_task_dependencies',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('task_id')
                    ->constrained('project_tasks')
                    ->cascadeOnDelete();

                $table->foreignId('depends_on_task_id')
                    ->constrained('project_tasks')
                    ->cascadeOnDelete();

                $table->enum('dependency_type', [
                    'finish_to_start',
                    'start_to_start',
                    'finish_to_finish',
                    'start_to_finish',
                ])->default('finish_to_start');

                $table->timestamps();

                $table->unique(['task_id', 'depends_on_task_id']);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | 6. Project Milestones
        |--------------------------------------------------------------------------
        */
        Schema::create('project_milestones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->date('planned_date')->nullable();
            $table->date('completed_date')->nullable();

            $table->enum('status', [
                'upcoming', 'in_progress', 'completed', 'delayed',
            ])->default('upcoming');

            $table->unsignedInteger('sort_order')->default(0);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['project_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | 7. Project Deliverables
        |--------------------------------------------------------------------------
        */
        Schema::create('project_deliverables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('milestone_id')
                ->nullable()
                ->constrained('project_milestones')
                ->nullOnDelete();

            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('version', 30)->nullable();

            $table->enum('status', [
                'planned',
                'in_progress',
                'submitted',
                'accepted',
                'rejected',
            ])->default('planned');

            $table->date('due_date')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('accepted_at')->nullable();

            $table->foreignId('accepted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | 8. Project Risks
        |--------------------------------------------------------------------------
        */
        Schema::create('project_risks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->string('title');
            $table->longText('description')->nullable();
            $table->longText('mitigation_plan')->nullable();

            $table->enum('category', [
                'technical',
                'budget',
                'schedule',
                'resource',
                'security',
                'other',
            ])->default('other');

            $table->unsignedTinyInteger('probability')->default(3);
            $table->unsignedTinyInteger('impact')->default(3);

            $table->enum('status', [
                'identified',
                'mitigating',
                'resolved',
                'accepted',
                'closed',
            ])->default('identified');

            $table->foreignId('owner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('review_date')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | 9. Project Scope Changes
        |--------------------------------------------------------------------------
        */
        Schema::create('project_scope_changes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->string('change_code', 50);
            $table->string('title');
            $table->longText('reason');

            $table->longText('current_scope')->nullable();
            $table->longText('proposed_scope');

            $table->text('budget_impact')->nullable();
            $table->text('schedule_impact')->nullable();

            $table->enum('status', [
                'draft',
                'submitted',
                'approved',
                'rejected',
                'implemented',
            ])->default('draft');

            $table->foreignId('requested_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'change_code']);
            $table->index(['project_id', 'status']);
        });

        /*
        |--------------------------------------------------------------------------
        | 10. Project Attachments
        |--------------------------------------------------------------------------
        */
        Schema::create('project_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('task_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('file_name');
            $table->string('file_path', 1024);
            $table->string('disk', 50)->default('public');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_hash', 128)->nullable();

            $table->timestamps();

            $table->index(['project_id', 'created_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | 11. Project Comments
        |--------------------------------------------------------------------------
        */
        Schema::create('project_comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('task_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('parent_comment_id')
                ->nullable()
                ->constrained('project_comments')
                ->nullOnDelete();

            $table->longText('body');
            $table->timestamp('edited_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'created_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | 12. Project Activities / Audit Trail
        |--------------------------------------------------------------------------
        */
        Schema::create('project_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('event', 100);
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('metadata')->nullable();

            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index(['project_id', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('project_activities');
            Schema::dropIfExists('project_comments');
            Schema::dropIfExists('project_attachments');
            Schema::dropIfExists('project_scope_changes');
            Schema::dropIfExists('project_risks');
            Schema::dropIfExists('project_deliverables');
            Schema::dropIfExists('project_milestones');
            Schema::dropIfExists('project_task_dependencies');
            Schema::dropIfExists('project_tasks');
            Schema::dropIfExists('project_members');
            Schema::dropIfExists('project_scopes');
            Schema::dropIfExists('projects');
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
