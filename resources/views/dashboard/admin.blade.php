@extends('layouts.admin')
@section('title','Admin dashboard')
@section('page-title','Business overview')
@section('content')
<div class="ws-intro"><div><h2>Welcome, {{ $user->name }}</h2><p>Manage customer relationships, delivery and billing.</p></div><div class="ws-actions"><a class="ws-btn" href="{{ route('admin.leads.create') }}">New lead</a><a class="ws-btn secondary" href="{{ route('admin.projects.create') }}">New project</a><a class="ws-btn secondary" href="{{ route('admin.invoices.create') }}">New invoice</a></div></div>
@include('partials.workspace-metrics')
<section class="ws-card"><h2>Outstanding balances</h2><div class="ws-actions">@forelse($balances as $balance)<strong>{{ $balance->currency }} {{ number_format($balance->outstanding,2) }}</strong>@empty<p>No outstanding sent invoices.</p>@endforelse</div></section>
@include('partials.workspace-projects')
<section class="ws-card"><h2>Recent leads</h2><div class="ws-table"><table><thead><tr><th>Contact</th><th>Company</th><th>Follow-up</th></tr></thead><tbody>@forelse($leads as $lead)<tr><td><a href="{{ route('admin.leads.show',$lead) }}">{{ trim($lead->first_name.' '.$lead->last_name) ?: 'View lead' }}</a></td><td>{{ $lead->company_name ?: '—' }}</td><td>{{ $lead->next_follow_up_at?->format('d M Y') ?? 'Not scheduled' }}</td></tr>@empty<tr><td colspan="3">No leads yet.</td></tr>@endforelse</tbody></table></div></section>
@include('partials.workspace-invoices')
@endsection