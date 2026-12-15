
{{-- resources/views/admin/projects/edit.blade.php --}}

@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <h1>Edit Project</h1>
            <p>{{ $project->project_code }} — {{ $project->name }}</p>
        </div>
        <a href="{{ route('admin.projects.show', $project) }}" class="pm-btn light">Back to Project</a>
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

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="pm-card pm-form">
        @csrf
        @method('PUT')

        <div class="pm-grid">
            <div class="pm-field">
                <label>Project Name *</label>
                <input name="name" required value="{{ old('name', $project->name) }}">
            </div>

            <div class="pm-field">
                <label>Project Type</label>
                <input name="project_type" value="{{ old('project_type', $project->project_type) }}">
            </div>

            <div class="pm-field">
                <label>Client Name</label>
                <input name="client_name" value="{{ old('client_name', $project->client_name) }}">
            </div>

            <div class="pm-field">
                <label>Client Email</label>
                <input type="email" name="client_email" value="{{ old('client_email', $project->client_email) }}">
            </div>

            <div class="pm-field">
                <label>Project Owner</label>
                <select name="owner_id">
                    <option value="">No owner</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('owner_id', $project->owner_id) == $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Budget</label>
                <input type="number" name="budget" min="0" step="0.01" value="{{ old('budget', $project->budget) }}">
            </div>

            <div class="pm-field">
                <label>Currency</label>
                <select name="currency">
                    @foreach(['INR','USD','EUR','GBP'] as $currency)
                        <option value="{{ $currency }}" @selected(old('currency', $project->currency) === $currency)>
                            {{ $currency }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
            </div>

            <div class="pm-field">
                <label>Planned End Date</label>
                <input type="date" name="planned_end_date" value="{{ old('planned_end_date', $project->planned_end_date?->format('Y-m-d')) }}">
            </div>

            <div class="pm-field">
                <label>Actual End Date</label>
                <input type="date" name="actual_end_date" value="{{ old('actual_end_date', $project->actual_end_date?->format('Y-m-d')) }}">
            </div>

            <div class="pm-field">
                <label>Priority *</label>
                <select name="priority" required>
                    @foreach(['low','medium','high','critical'] as $priority)
                        <option value="{{ $priority }}" @selected(old('priority', $project->priority) === $priority)>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Status *</label>
                <select name="status" required>
                    @foreach(['draft','planning','active','on_hold','completed','cancelled','archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Visibility *</label>
                <select name="visibility" required>
                    @foreach(['private','team','organization'] as $visibility)
                        <option value="{{ $visibility }}" @selected(old('visibility', $project->visibility) === $visibility)>
                            {{ ucfirst($visibility) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Progress (%) *</label>
                <input type="number" name="progress" min="0" max="100" required value="{{ old('progress', $project->progress) }}">
            </div>

            <div class="pm-field full">
                <label>Description</label>
                <textarea name="description" rows="5">{{ old('description', $project->description) }}</textarea>
            </div>
        </div>

        <div class="pm-footer">
            <a href="{{ route('admin.projects.show', $project) }}" class="pm-btn light">Cancel</a>
            <button type="submit" class="pm-btn">Save Changes</button>
        </div>
    </form>
</div>

<style>
.pm-page{padding:24px;color:#252525}.pm-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}.pm-heading h1{margin:0 0 6px;font-size:27px}.pm-heading p{margin:0;color:#777}.pm-card{padding:24px;background:white;border:1px solid #eee;border-radius:12px}.pm-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.pm-field{display:flex;flex-direction:column;gap:8px;min-width:0}.pm-field label{font-weight:600;font-size:14px}.pm-field input,.pm-field select,.pm-field textarea{box-sizing:border-box;width:100%;padding:11px 12px;border:1px solid #ddd;border-radius:7px;background:white;font:inherit}.pm-field textarea{resize:vertical}.pm-field.full{grid-column:1/-1}.pm-btn{display:inline-block;border:0;border-radius:7px;background:#f47721;color:white;padding:11px 16px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:white;color:#444;border:1px solid #ddd}.pm-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid #eee}.pm-alert{padding:12px;background:#fff0f0;color:#a32121;border-radius:8px;margin-bottom:16px}.pm-alert ul{margin:0;padding-left:20px}@media(max-width:700px){.pm-page{padding:14px}.pm-grid{grid-template-columns:1fr}.pm-field.full{grid-column:auto}.pm-card{padding:16px}.pm-heading{align-items:flex-start;flex-direction:column}}
</style>
@endsection
