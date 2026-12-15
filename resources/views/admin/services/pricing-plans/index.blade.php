@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Pricing Plans</h1><p class="text-muted mb-0">Configure service-specific pricing tiers.</p></div><a class="btn btn-primary" href="{{ route('admin.pricing-plans.create') }}">Add Pricing Plan</a></div>
    @include('admin.services.partials.alerts')
    <form method="GET" class="card card-body mb-3"><div class="row g-3 align-items-end">
        <div class="col-md-5"><label class="form-label" for="search">Search</label><input id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Plan or service"></div>
        <div class="col-md-4"><label class="form-label" for="service_id">Service</label><select id="service_id" name="service_id" class="form-select"><option value="">All services</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected((string) request('service_id') === (string) $service->id)>{{ $service->name }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option><option value="1" @selected(request('status') === '1')>Active</option><option value="0" @selected(request('status') === '0')>Inactive</option></select></div>
        <div class="col-12 d-flex gap-2"><button class="btn btn-dark">Filter</button><a class="btn btn-outline-secondary" href="{{ route('admin.pricing-plans.index') }}">Reset</a></div>
    </div></form>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Plan</th><th>Service</th><th>Price</th><th>Billing</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($plans as $plan)
            <tr><td><div class="fw-semibold">{{ $plan->name }}</div><div class="small text-muted">{{ $plan->slug }}</div></td><td>{{ $plan->service?->name ?? '—' }}</td><td>{{ $plan->currency }} {{ number_format((float) $plan->price, 2) }}</td><td>{{ str_replace('_', ' ', ucfirst($plan->billing_type)) }}</td><td><span class="badge {{ $plan->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span></td><td><div class="d-flex justify-content-end gap-2"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.pricing-plans.show', $plan) }}">View</a><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.pricing-plans.edit', $plan) }}">Edit</a><form method="POST" action="{{ route('admin.pricing-plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-5">No pricing plans found.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $plans->links() }}</div></div>
</div>
@endsection
