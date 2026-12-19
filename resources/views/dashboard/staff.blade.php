@extends('layouts.admin')
@section('title','Staff dashboard')
@section('page-title','Staff dashboard')
@section('content')
<div class="ws-intro"><h2>Welcome, {{ $user->name }}</h2><a class="ws-btn secondary" href="{{ route('account') }}">My account</a></div>
@include('partials.workspace-metrics')
@include('partials.workspace-projects')
<section class="ws-card"><h2>Assigned tasks</h2><div class="ws-table"><table><thead><tr><th>Task</th><th>Status</th><th>Due</th></tr></thead><tbody>@forelse($tasks as $task)<tr><td>{{ $task->title }}</td><td>{{ str_replace('_',' ',$task->status) }}</td><td>{{ $task->due_date?->format('d M Y') ?? '—' }}</td></tr>@empty<tr><td colspan="3">No assigned tasks.</td></tr>@endforelse</tbody></table></div>{{ $tasks->appends(request()->except('tasks'))->links() }}</section>
@endsection