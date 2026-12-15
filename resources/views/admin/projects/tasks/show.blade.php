
{{-- resources/views/admin/projects/tasks/show.blade.php --}}

@extends('layouts.admin')

@section('title', $task->title)

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <a href="{{ route('admin.projects.tasks.index', $project) }}" class="pm-back">← All Tasks</a>
            <h1>{{ $task->title }}</h1>
            <p>{{ $task->task_code }} · Project: {{ $project->name }}</p>
        </div>
        <div class="pm-actions">
            <a href="{{ route('admin.projects.tasks.edit', [$project, $task]) }}" class="pm-btn">Edit Task</a>
            <a href="{{ route('admin.projects.show', $project) }}" class="pm-btn light">View Project</a>
        </div>
    </div>

    @if(session('success'))
        <div class="pm-success">{{ session('success') }}</div>
    @endif

    <div class="pm-stats">
        <div class="pm-stat"><span>Status</span><strong>{{ ucwords(str_replace('_', ' ', $task->status)) }}</strong></div>
        <div class="pm-stat"><span>Priority</span><strong>{{ ucfirst($task->priority) }}</strong></div>
        <div class="pm-stat"><span>Type</span><strong>{{ ucfirst($task->type) }}</strong></div>
        <div class="pm-stat"><span>Progress</span><strong>{{ (int) $task->progress }}%</strong></div>
    </div>

    <div class="pm-columns">
        <div class="pm-card pm-section">
            <h2>Task Details</h2>
            <div class="pm-progress">
                <span style="width:{{ min(100, max(0, (int) $task->progress)) }}%"></span>
            </div>
            <p><strong>{{ (int) $task->progress }}% complete</strong></p>

            <h3>Description</h3>
            <p class="pm-description">{{ $task->description ?: 'No description provided.' }}</p>

            <div class="pm-detail">
                <span>Parent Task</span>
                @if($task->parentTask)
                    <a href="{{ route('admin.projects.tasks.show', [$project, $task->parentTask]) }}">
                        {{ $task->parentTask->title }}
                    </a>
                @else
                    <strong>None</strong>
                @endif
            </div>
            <div class="pm-detail"><span>Created By</span><strong>{{ $task->creator?->name ?? 'Unknown' }}</strong></div>
            <div class="pm-detail"><span>Assigned To</span><strong>{{ $task->assignee?->name ?? 'Unassigned' }}</strong></div>
            <div class="pm-detail"><span>Start Date</span><strong>{{ $task->start_date?->format('d M Y') ?? '—' }}</strong></div>
            <div class="pm-detail"><span>Due Date</span><strong>{{ $task->due_date?->format('d M Y') ?? '—' }}</strong></div>
            <div class="pm-detail"><span>Started At</span><strong>{{ $task->started_at?->format('d M Y, h:i A') ?? '—' }}</strong></div>
            <div class="pm-detail"><span>Completed At</span><strong>{{ $task->completed_at?->format('d M Y, h:i A') ?? '—' }}</strong></div>
        </div>

        <div>
            <div class="pm-card pm-section">
                <h2>Time Tracking</h2>
                <div class="pm-detail">
                    <span>Estimated Hours</span>
                    <strong>{{ $task->estimated_hours ?? '—' }}</strong>
                </div>
                <div class="pm-detail">
                    <span>Actual Hours</span>
                    <strong>{{ $task->actual_hours ?? '—' }}</strong>
                </div>
            </div>

            <div class="pm-card pm-section">
                <h2>Subtasks</h2>
                @forelse($task->subtasks as $subtask)
                    <div class="pm-list-item">
                        <div>
                            <a href="{{ route('admin.projects.tasks.show', [$project, $subtask]) }}">
                                {{ $subtask->title }}
                            </a>
                            <small>{{ $subtask->task_code }}</small>
                        </div>
                        <span>{{ ucwords(str_replace('_', ' ', $subtask->status)) }}</span>
                    </div>
                @empty
                    <p class="pm-muted">No subtasks.</p>
                @endforelse
            </div>

            <div class="pm-card pm-section">
                <h2>Dependencies</h2>
                @forelse($task->dependencies as $dependency)
                    @if($dependency->dependsOnTask)
                        <div class="pm-list-item">
                            <div>
                                <a href="{{ route('admin.projects.tasks.show', [$project, $dependency->dependsOnTask]) }}">
                                    {{ $dependency->dependsOnTask->title }}
                                </a>
                                <small>{{ $dependency->dependency_type }}</small>
                            </div>
                            <span>{{ ucwords(str_replace('_', ' ', $dependency->dependsOnTask->status)) }}</span>
                        </div>
                    @endif
                @empty
                    <p class="pm-muted">No dependencies recorded.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="pm-card pm-section">
        <h2>Comments</h2>
        @forelse($task->comments as $comment)
            <div class="pm-comment">
                <strong>{{ $comment->user?->name ?? 'Unknown user' }}</strong>
                <small>{{ $comment->created_at?->format('d M Y, h:i A') }}</small>
                <p>{{ $comment->body }}</p>
            </div>
        @empty
            <p class="pm-muted">No comments yet.</p>
        @endforelse
        <p class="pm-note">Comment creation can be added with a dedicated POST route and validation.</p>
    </div>

    <div class="pm-card pm-section">
        <h2>Attachments</h2>
        @forelse($task->attachments as $attachment)
            <div class="pm-list-item">
                <div>
                    <strong>{{ $attachment->file_name }}</strong>
                    <small>
                        {{ $attachment->mime_type ?: 'File' }}
                        · {{ number_format(($attachment->file_size ?? 0) / 1024, 1) }} KB
                    </small>
                </div>
                <span>{{ $attachment->uploader?->name ?? 'Unknown' }}</span>
            </div>
        @empty
            <p class="pm-muted">No attachments uploaded.</p>
        @endforelse
    </div>
</div>

<style>
.pm-page{padding:24px;color:#282828}.pm-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}.pm-heading h1{font-size:27px;margin:8px 0}.pm-heading p{color:#777;margin:0}.pm-back{color:#e96c16;text-decoration:none}.pm-actions{display:flex;gap:10px;flex-wrap:wrap}.pm-btn{display:inline-block;background:#f47721;color:white;border:0;border-radius:7px;padding:11px 15px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:white;color:#444;border:1px solid #ddd}.pm-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}.pm-stat,.pm-card{background:#fff;border:1px solid #eee;border-radius:12px}.pm-stat{padding:18px}.pm-stat span{display:block;color:#777;font-size:13px;margin-bottom:8px}.pm-stat strong{font-size:18px}.pm-columns{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.pm-section{padding:20px;margin-bottom:18px}.pm-section h2{font-size:18px;margin:0 0 18px}.pm-section h3{font-size:15px;margin-top:24px}.pm-progress{height:9px;background:#eee;border-radius:12px;overflow:hidden;margin:14px 0}.pm-progress span{display:block;height:100%;background:#f47721}.pm-description{white-space:pre-line;line-height:1.7;color:#555}.pm-detail{display:flex;justify-content:space-between;align-items:flex-start;gap:15px;padding:12px 0;border-bottom:1px solid #eee;font-size:14px}.pm-detail:last-child{border-bottom:0}.pm-detail span{color:#777}.pm-detail strong{text-align:right}.pm-detail a,.pm-list-item a{color:#e96c16;text-decoration:none}.pm-list-item{display:flex;justify-content:space-between;gap:10px;padding:13px 0;border-bottom:1px solid #eee;font-size:14px}.pm-list-item:last-child{border-bottom:0}.pm-list-item small,.pm-comment small{display:block;color:#888;margin-top:5px}.pm-list-item span{font-size:12px;color:#666;text-align:right}.pm-muted{color:#888}.pm-comment{padding:14px 0;border-bottom:1px solid #eee}.pm-comment p{white-space:pre-line;line-height:1.6}.pm-note{color:#777;font-size:13px}.pm-success{padding:12px;background:#e8f8ee;color:#176b37;border-radius:8px;margin-bottom:16px}@media(max-width:850px){.pm-columns{grid-template-columns:1fr}.pm-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.pm-page{padding:14px}.pm-heading{align-items:flex-start;flex-direction:column}.pm-section{padding:15px}}
</style>
@endsection
