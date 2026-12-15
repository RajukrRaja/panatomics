@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Service Packages</h1><p class="text-muted mb-0">Bundle services into agency packages.</p></div><a class="btn btn-primary" href="{{ route('admin.service-packages.create') }}">Add Package</a></div>
    @include('admin.services.partials.alerts')
    <form method="GET" class="card card-body mb-3"><div class="row g-3 align-items-end">
        <div class="col-md-8"><label class="form-label" for="search">Search</label><input id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Package name or slug"></div>
        <div class="col-md-4"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option><option value="1" @selected(request('status') === '1')>Active</option><option value="0" @selected(request('status') === '0')>Inactive</option></select></div>
        <div class="col-12 d-flex gap-2"><button class="btn btn-dark">Filter</button><a class="btn btn-outline-secondary" href="{{ route('admin.service-packages.index') }}">Reset</a></div>
    </div></form>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Package</th><th>Price</th><th>Items</th><th>Status</th><th>Featured</th><th class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($packages as $package)
            <tr><td><div class="fw-semibold">{{ $package->name }}</div><div class="small text-muted">{{ $package->slug }}</div></td><td>{{ $package->currency }} {{ number_format((float) $package->price, 2) }}</td><td>{{ $package->items_count }}</td><td><span class="badge {{ $package->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $package->is_active ? 'Active' : 'Inactive' }}</span></td><td>{{ $package->is_featured ? 'Yes' : 'No' }}</td><td><div class="d-flex justify-content-end gap-2"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.service-packages.show', $package) }}">View</a><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.service-packages.edit', $package) }}">Edit</a><form method="POST" action="{{ route('admin.service-packages.destroy', $package) }}" onsubmit="return confirm('Delete this package?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-5">No packages found.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $packages->links() }}</div></div>
</div>
@endsection
