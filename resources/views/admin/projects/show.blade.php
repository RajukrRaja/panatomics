
{{-- resources/views/admin/projects/show.blade.php --}}

@extends('layouts.admin')

@section('title', $project->name)

@section('content')
<div class="pm-page">
<section class="ws-card"><h2>Client portal access</h2><form method="POST" action="{{ route('admin.projects.clients.store',$project) }}" class="ws-actions">@csrf<label for="client-user">Client account</label><select id="client-user" name="user_id" required><option value="">Select client</option>@foreach($clientUsers as $client)<option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>@endforeach</select><button class="ws-btn">Grant access</button></form>
@foreach($project->members as $member)
@if(!$member->left_at && $member->user && in_array($member->user->role,['client','user']))
<form class="ws-actions" method="POST" action="{{ route('admin.projects.clients.destroy',[$project,$member->user]) }}">@csrf @method('DELETE')<span>{{ $member->user->name }}</span><button class="ws-btn secondary" type="submit">Revoke membership</button></form>
@endif
@endforeach</section>
    <div class="pm-heading">
        <div>
            <a href="{{ route('admin.projects.index') }}" class="pm-back">← All Projects</a>
            <h1>{{ $project->name }}</h1>
            <p>{{ $project->project_code }} · {{ $project->client_name ?: 'No client specified' }}</p>
        </div>
        <div class="pm-actions">
            <a href="{{ route('admin.projects.tasks.create', $project) }}" class="pm-btn">+ Add Task</a>
            <a href="{{ route('admin.projects.edit', $project) }}" class="pm-btn light">Edit Project</a>
        </div>
    </div>

    @if(session('success'))
        <div class="pm-success">{{ session('success') }}</div>
    @endif

    <div class="pm-stats">
        <div class="pm-stat"><span>Status</span><strong>{{ ucwords(str_replace('_', ' ', $project->status)) }}</strong></div>
        <div class="pm-stat"><span>Priority</span><strong>{{ ucfirst($project->priority) }}</strong></div>
        <div class="pm-stat"><span>Tasks</span><strong>{{ $project->tasks_count }}</strong></div>
        <div class="pm-stat"><span>Team Members</span><strong>{{ $project->members_count }}</strong></div>
        <div class="pm-stat"><span>Budget</span><strong>{{ $project->currency }} {{ number_format((float) $project->budget, 2) }}</strong></div>
    </div>

    <div class="pm-card pm-section">
        <h2>Project Progress</h2>
        <div class="pm-progress"><span style="width:{{ min(100, max(0, (int) $project->progress)) }}%"></span></div>
        <strong>{{ (int) $project->progress }}% complete</strong>
        @if($project->description)
            <p class="pm-description">{{ $project->description }}</p>
        @endif
        <div class="pm-meta">
            <div><span>Owner</span><strong>{{ $project->owner?->name ?? 'Unassigned' }}</strong></div>
            <div><span>Start Date</span><strong>{{ $project->start_date?->format('d M Y') ?? '—' }}</strong></div>
            <div><span>Planned End</span><strong>{{ $project->planned_end_date?->format('d M Y') ?? '—' }}</strong></div>
            <div><span>Actual End</span><strong>{{ $project->actual_end_date?->format('d M Y') ?? '—' }}</strong></div>
        </div>
    </div>

    <div class="pm-card pm-section">
        <div class="pm-section-head">
            <h2>Tasks</h2>
            <a href="{{ route('admin.projects.tasks.index', $project) }}">View all tasks</a>
        </div>
        <div class="pm-table-wrap">
            <table>
                <thead><tr><th>Task</th><th>Assignee</th><th>Status</th><th>Priority</th><th>Progress</th><th>Due Date</th></tr></thead>
                <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td>
                            <a href="{{ route('admin.projects.tasks.show', [$project, $task]) }}">{{ $task->title }}</a>
                            <small>{{ $task->task_code }}</small>
                        </td>
                        <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $task->status)) }}</td>
                        <td>{{ ucfirst($task->priority) }}</td>
                        <td>{{ (int) $task->progress }}%</td>
                        <td>{{ $task->due_date?->format('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="pm-empty">No tasks added yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pm-pagination">{{ $tasks->links() }}</div>
    </div>

    <div class="pm-columns">
        <div class="pm-card pm-section">
            <h2>Team Members</h2>
            @forelse($project->members as $member)
                <div class="pm-list-item">
                    <div>
                        <strong>{{ $member->user?->name ?? 'User #'.$member->user_id }}</strong>
                        <small>{{ $member->user?->email ?? '' }}</small>
                    </div>
                    <span>{{ ucfirst($member->role) }}</span>
                </div>
            @empty
                <p class="pm-muted">No team members found.</p>
            @endforelse
        </div>

        <div class="pm-card pm-section">
            <h2>Milestones</h2>
            @forelse($project->milestones as $milestone)
                <div class="pm-list-item">
                    <div>
                        <strong>{{ $milestone->title }}</strong>
                        <small>{{ $milestone->planned_date?->format('d M Y') ?? 'No date' }}</small>
                    </div>
                    <span>{{ ucfirst(str_replace('_', ' ', $milestone->status)) }}</span>
                </div>
            @empty
                <p class="pm-muted">No milestones added.</p>
            @endforelse
        </div>

        <div class="pm-card pm-section">
            <h2>Deliverables</h2>
            @forelse($project->deliverables as $deliverable)
                <div class="pm-list-item">
                    <div>
                        <strong>{{ $deliverable->title }}</strong>
                        <small>Due: {{ $deliverable->due_date?->format('d M Y') ?? '—' }}</small>
                    </div>
                    <span>{{ ucfirst($deliverable->status) }}</span>
                </div>
            @empty
                <p class="pm-muted">No deliverables added.</p>
            @endforelse
        </div>

        <div class="pm-card pm-section">
            <h2>Risks</h2>
            @forelse($project->risks as $risk)
                <div class="pm-list-item">
                    <div>
                        <strong>{{ $risk->title }}</strong>
                        <small>Risk score: {{ $risk->risk_score }}</small>
                    </div>
                    <span>{{ ucfirst($risk->status) }}</span>
                </div>
            @empty
                <p class="pm-muted">No risks recorded.</p>
            @endforelse
        </div>
    </div>

    <div class="pm-card pm-section">
        <h2>Recent Activity</h2>
        @forelse($project->activities->sortByDesc('created_at')->take(10) as $activity)
            <div class="pm-activity">
                <strong>{{ $activity->description ?: $activity->event }}</strong>
                <small>{{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at?->format('d M Y, h:i A') }}</small>
            </div>
        @empty
            <p class="pm-muted">No activity recorded yet.</p>
        @endforelse
    </div>
</div>

<style>
.pm-page{padding:24px;color:#282828}.pm-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}.pm-heading h1{font-size:27px;margin:8px 0}.pm-heading p{color:#777;margin:0}.pm-back{color:#e96c16;text-decoration:none}.pm-actions{display:flex;gap:10px;flex-wrap:wrap}.pm-btn{display:inline-block;border:0;border-radius:7px;background:#f47721;color:white;padding:11px 15px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:white;color:#444;border:1px solid #ddd}.pm-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;margin-bottom:18px}.pm-stat,.pm-card{background:#fff;border:1px solid #eee;border-radius:12px}.pm-stat{padding:18px}.pm-stat span,.pm-meta span{display:block;color:#777;font-size:13px;margin-bottom:8px}.pm-stat strong{font-size:18px}.pm-section{padding:20px;margin-bottom:18px}.pm-section h2{font-size:18px;margin:0 0 18px}.pm-progress{height:9px;border-radius:20px;background:#eee;overflow:hidden;margin:14px 0 8px}.pm-progress span{display:block;height:100%;background:#f47721}.pm-description{white-space:pre-line;color:#555;line-height:1.7;margin-top:20px}.pm-meta{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-top:22px;padding-top:18px;border-top:1px solid #eee}.pm-meta strong{font-size:14px}.pm-section-head{display:flex;justify-content:space-between;align-items:center}.pm-section-head a,.pm-table a{color:#e96c16;text-decoration:none}.pm-table-wrap{overflow-x:auto}.pm-table-wrap table{width:100%;min-width:700px;border-collapse:collapse}.pm-table-wrap th,.pm-table-wrap td{padding:13px;border-bottom:1px solid #eee;text-align:left;font-size:14px}.pm-table-wrap th{background:#fafafa;color:#666}.pm-table-wrap small,.pm-list-item small,.pm-activity small{display:block;color:#888;margin-top:5px}.pm-empty,.pm-muted{color:#888;text-align:center;padding:18px}.pm-pagination{padding-top:16px}.pm-columns{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.pm-list-item{display:flex;justify-content:space-between;gap:10px;padding:13px 0;border-bottom:1px solid #eee;font-size:14px}.pm-list-item:last-child{border-bottom:0}.pm-list-item span{color:#666;font-size:13px}.pm-activity{padding:13px 0;border-bottom:1px solid #eee}.pm-activity:last-child{border-bottom:0}.pm-success{background:#e8f8ee;color:#176b37;border-radius:8px;padding:12px;margin-bottom:16px}@media(max-width:900px){.pm-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.pm-meta{grid-template-columns:repeat(2,minmax(0,1fr))}.pm-columns{grid-template-columns:1fr}}@media(max-width:600px){.pm-page{padding:14px}.pm-heading{align-items:flex-start;flex-direction:column}.pm-stats{grid-template-columns:1fr 1fr}.pm-section{padding:14px}}
</style>
@endsection
