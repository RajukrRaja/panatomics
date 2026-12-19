@extends('layouts.admin')
@section('title',$project->name)
@section('page-title',$project->name)
@section('content')
<a href="{{ route('dashboard') }}">Back to dashboard</a>
<section class="ws-card"><h2>Project status</h2><p>{{ $project->project_code }} · {{ str_replace('_',' ',$project->status) }}</p><progress max="100" value="{{ max(0,min(100,$project->progress ?? 0)) }}"></progress> {{ $project->progress ?? 0 }}%<p>Target date: {{ $project->planned_end_date?->format('d M Y') ?? 'Not scheduled' }}</p></section>
<section class="ws-card"><h2>Milestones</h2><div class="ws-table"><table><thead><tr><th>Milestone</th><th>Status</th><th>Target date</th></tr></thead><tbody>@forelse($project->milestones as $milestone)<tr><td>{{ $milestone->title }}</td><td>{{ str_replace('_',' ',$milestone->status) }}</td><td>{{ $milestone->planned_date?->format('d M Y') ?? '—' }}</td></tr>@empty<tr><td colspan="3">No milestones scheduled.</td></tr>@endforelse</tbody></table></div></section>
@endsection