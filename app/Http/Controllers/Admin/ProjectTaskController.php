<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectTaskController extends Controller
{
    /**
     * Display tasks belonging to a project.
     */
    public function index(Project $project)
    {
        $tasks = $project->tasks()
            ->with(['assignee', 'creator', 'parentTask'])
            ->withCount('subtasks')
            ->latest()
            ->paginate(15);

        return view('admin.projects.tasks.index', compact(
            'project',
            'tasks'
        ));
    }

    /**
     * Show the create task form.
     */
    public function create(Project $project)
    {
        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $parentTasks = $project->tasks()
            ->orderBy('title')
            ->get(['id', 'title', 'task_code']);

        return view('admin.projects.tasks.create', compact(
            'project',
            'users',
            'parentTasks'
        ));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'parent_task_id' => [
                'nullable',
                'integer',
                Rule::exists('project_tasks', 'id')
                    ->where('project_id', $project->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'type' => [
                'required',
                Rule::in([
                    'task',
                    'bug',
                    'feature',
                    'improvement',
                ]),
            ],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'status' => [
                'required',
                Rule::in([
                    'backlog',
                    'todo',
                    'in_progress',
                    'in_review',
                    'blocked',
                    'completed',
                    'cancelled',
                ]),
            ],
            'progress' => ['nullable', 'integer', 'between:0,100'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'actual_hours' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $task = DB::transaction(function () use (
            $request,
            $project,
            $validated
        ) {
            $status = $validated['status'];
            $progress = $status === 'completed'
                ? 100
                : ($validated['progress'] ?? 0);

            $task = $project->tasks()->create([
                'parent_task_id' => $validated['parent_task_id'] ?? null,
                'task_code' => $this->generateTaskCode($project),
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'created_by' => $request->user()->id,
                'type' => $validated['type'],
                'priority' => $validated['priority'],
                'status' => $status,
                'progress' => $progress,
                'estimated_hours' => $validated['estimated_hours'] ?? null,
                'actual_hours' => $validated['actual_hours'] ?? 0,
                'start_date' => $validated['start_date'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'sort_order' => $validated['sort_order'] ?? 0,
                'started_at' => $status === 'in_progress' ? now() : null,
                'completed_at' => $status === 'completed' ? now() : null,
            ]);

            $this->logActivity(
                $project,
                $task,
                $request,
                'task_created',
                'Task created: ' . $task->title,
                null,
                $task->only([
                    'task_code',
                    'title',
                    'status',
                    'priority',
                    'assigned_to',
                ])
            );

            return $task;
        });

        return redirect()
            ->route('admin.projects.tasks.show', [$project, $task])
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display task details.
     */
    public function show(Project $project, ProjectTask $task)
    {
        $this->ensureTaskBelongsToProject($project, $task);

        $task->load([
            'project',
            'assignee',
            'creator',
            'parentTask',
            'subtasks',
            'dependencies.dependsOnTask',
            'dependentOnTasks',
            'dependents',
            'attachments.uploader',
            'comments.user',
        ]);

        return view('admin.projects.tasks.show', compact(
            'project',
            'task'
        ));
    }

    /**
     * Show the edit task form.
     */
    public function edit(Project $project, ProjectTask $task)
    {
        $this->ensureTaskBelongsToProject($project, $task);

        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $parentTasks = $project->tasks()
            ->where('id', '!=', $task->id)
            ->orderBy('title')
            ->get(['id', 'title', 'task_code']);

        return view('admin.projects.tasks.edit', compact(
            'project',
            'task',
            'users',
            'parentTasks'
        ));
    }

    /**
     * Update a task.
     */
    public function update(
        Request $request,
        Project $project,
        ProjectTask $task
    ) {
        $this->ensureTaskBelongsToProject($project, $task);

        $validated = $request->validate([
            'parent_task_id' => [
                'nullable',
                'integer',
                Rule::exists('project_tasks', 'id')
                    ->where('project_id', $project->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'type' => [
                'required',
                Rule::in([
                    'task',
                    'bug',
                    'feature',
                    'improvement',
                ]),
            ],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'status' => [
                'required',
                Rule::in([
                    'backlog',
                    'todo',
                    'in_progress',
                    'in_review',
                    'blocked',
                    'completed',
                    'cancelled',
                ]),
            ],
            'progress' => ['nullable', 'integer', 'between:0,100'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'actual_hours' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (
            !empty($validated['parent_task_id'])
            && (int) $validated['parent_task_id'] === (int) $task->id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_task_id' => 'A task cannot be its own parent.',
                ]);
        }

        // Prevent a task from becoming a descendant of itself.
        if (!empty($validated['parent_task_id'])) {
            $parent = ProjectTask::findOrFail(
                $validated['parent_task_id']
            );

            $this->ensureTaskBelongsToProject($project, $parent);

            $ancestor = $parent;

            while ($ancestor) {
                if ((int) $ancestor->id === (int) $task->id) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'parent_task_id' =>
                                'A task cannot be placed under its own descendant.',
                        ]);
                }

                $ancestor = $ancestor->parentTask;
            }
        }

        $oldValues = $task->only([
            'title',
            'status',
            'priority',
            'progress',
            'assigned_to',
            'due_date',
        ]);

        DB::transaction(function () use (
            $request,
            $project,
            $task,
            $validated,
            $oldValues
        ) {
            $status = $validated['status'];

            $task->parent_task_id = $validated['parent_task_id'] ?? null;
            $task->title = $validated['title'];
            $task->description = $validated['description'] ?? null;
            $task->assigned_to = $validated['assigned_to'] ?? null;
            $task->type = $validated['type'];
            $task->priority = $validated['priority'];
            $task->status = $status;
            $task->progress = $status === 'completed'
                ? 100
                : ($validated['progress'] ?? 0);
            $task->estimated_hours = $validated['estimated_hours'] ?? null;
            $task->actual_hours = $validated['actual_hours'] ?? null;
            $task->start_date = $validated['start_date'] ?? null;
            $task->due_date = $validated['due_date'] ?? null;
            $task->sort_order = $validated['sort_order'] ?? 0;

            if (
                in_array($status, ['in_progress', 'in_review'])
                && !$task->started_at
            ) {
                $task->started_at = now();
            }

            if ($status === 'completed') {
                $task->completed_at ??= now();
            } else {
                $task->completed_at = null;
            }

            $task->save();

            $this->logActivity(
                $project,
                $task,
                $request,
                'task_updated',
                'Task updated: ' . $task->title,
                $oldValues,
                $task->only([
                    'title',
                    'status',
                    'priority',
                    'progress',
                    'assigned_to',
                    'due_date',
                ])
            );
        });

        return redirect()
            ->route('admin.projects.tasks.show', [$project, $task])
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Soft-delete a task.
     */
    public function destroy(
        Request $request,
        Project $project,
        ProjectTask $task
    ) {
        $this->ensureTaskBelongsToProject($project, $task);

        DB::transaction(function () use ($request, $project, $task) {
            $this->logActivity(
                $project,
                $task,
                $request,
                'task_deleted',
                'Task deleted: ' . $task->title,
                $task->only([
                    'task_code',
                    'title',
                    'status',
                    'priority',
                ]),
                null
            );

            $task->delete();
        });

        return redirect()
            ->route('admin.projects.tasks.index', $project)
            ->with('success', 'Task deleted successfully.');
    }

    /**
     * Ensure the task belongs to the selected project.
     */
    private function ensureTaskBelongsToProject(
        Project $project,
        ProjectTask $task
    ): void {
        abort_unless(
            (int) $task->project_id === (int) $project->id,
            404
        );
    }

    /**
     * Generate a unique task code inside a project.
     */
    private function generateTaskCode(Project $project): string
    {
        do {
            $code = 'TASK-' . $project->id . '-'
                . strtoupper(Str::random(6));
        } while (
            ProjectTask::where('project_id', $project->id)
                ->where('task_code', $code)
                ->exists()
        );

        return $code;
    }

    /**
     * Log task activity.
     */
    private function logActivity(
        Project $project,
        ProjectTask $task,
        Request $request,
        string $event,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        ProjectActivity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'event' => $event,
            'subject_type' => ProjectTask::class,
            'subject_id' => $task->id,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => [],
            'ip_address' => $request->ip(),
        ]);
    }
}
