
{{-- resources/views/admin/projects/tasks/create.blade.php --}}

@extends('layouts.admin')

@section('title', 'Create Task')

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <a href="{{ route('admin.projects.tasks.index', $project) }}" class="pm-back">← Back to Tasks</a>
            <h1>Create Task</h1>
            <p>Project: {{ $project->name }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="pm-alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.tasks.store', $project) }}" method="POST" class="pm-card pm-form">
        @csrf

        <div class="pm-grid">
            <div class="pm-field full">
                <label>Task Title *</label>
                <input name="title" required value="{{ old('title') }}" maxlength="255" placeholder="Build authentication API">
            </div>

            <div class="pm-field">
                <label>Parent Task</label>
                <select name="parent_task_id">
                    <option value="">No parent task</option>
                    @foreach($parentTasks as $parent)
                        <option value="{{ $parent->id }}" @selected(old('parent_task_id') == $parent->id)>
                            {{ $parent->task_code }} — {{ $parent->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Assign To</label>
                <select name="assigned_to">
                    <option value="">Unassigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('assigned_to') == $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Task Type *</label>
                <select name="type" required>
                    @foreach(['task','bug','feature','improvement'] as $type)
                        <option value="{{ $type }}" @selected(old('type', 'task') === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Priority *</label>
                <select name="priority" required>
                    @foreach(['low','medium','high','critical'] as $priority)
                        <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Status *</label>
                <select name="status" required>
                    @foreach(['backlog','todo','in_progress','in_review','blocked','completed','cancelled'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'todo') === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Progress (%)</label>
                <input type="number" name="progress" min="0" max="100" value="{{ old('progress', 0) }}">
            </div>

            <div class="pm-field">
                <label>Estimated Hours</label>
                <input type="number" name="estimated_hours" min="0" step="0.25" value="{{ old('estimated_hours') }}">
            </div>

            <div class="pm-field">
                <label>Actual Hours</label>
                <input type="number" name="actual_hours" min="0" step="0.25" value="{{ old('actual_hours') }}">
            </div>

            <div class="pm-field">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}">
            </div>

            <div class="pm-field">
                <label>Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}">
            </div>

            <div class="pm-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}">
            </div>

            <div class="pm-field full">
                <label>Description</label>
                <textarea name="description" rows="5" placeholder="Describe the task and expected outcome...">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pm-footer">
            <a href="{{ route('admin.projects.tasks.index', $project) }}" class="pm-btn light">Cancel</a>
            <button class="pm-btn" type="submit">Create Task</button>
        </div>
    </form>
</div>

<style>
.pm-page{padding:24px;color:#282828}.pm-heading{margin-bottom:24px}.pm-heading h1{margin:8px 0;font-size:27px}.pm-heading p{margin:0;color:#777}.pm-back{color:#e96c16;text-decoration:none}.pm-card{background:white;border:1px solid #eee;border-radius:12px;padding:24px}.pm-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.pm-field{display:flex;flex-direction:column;gap:8px;min-width:0}.pm-field label{font-size:14px;font-weight:600}.pm-field input,.pm-field select,.pm-field textarea{box-sizing:border-box;width:100%;padding:11px 12px;border:1px solid #ddd;border-radius:7px;background:white;font:inherit}.pm-field textarea{resize:vertical}.pm-field.full{grid-column:1/-1}.pm-btn{display:inline-block;border:0;border-radius:7px;background:#f47721;color:white;padding:11px 16px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:white;color:#444;border:1px solid #ddd}.pm-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid #eee}.pm-alert{padding:12px;background:#fff0f0;color:#a32121;border-radius:8px;margin-bottom:16px}.pm-alert ul{margin:0;padding-left:20px}@media(max-width:700px){.pm-page{padding:14px}.pm-card{padding:16px}.pm-grid{grid-template-columns:1fr}.pm-field.full{grid-column:auto}}
</style>
@endsection
