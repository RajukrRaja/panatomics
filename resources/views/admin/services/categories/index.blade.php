@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Service Categories</h1><p class="text-muted mb-0">Organize services into categories.</p></div>
        <a href="{{ route('admin.service-categories.create') }}" class="btn btn-primary">Add Category</a>
    </div>
    @include('admin.services.partials.alerts')
    <form method="GET" class="card card-body mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-8"><label class="form-label" for="search">Search</label><input id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Category name or slug"></div>
            <div class="col-md-4"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select"><option value="">All statuses</option><option value="1" @selected(request('status') === '1')>Active</option><option value="0" @selected(request('status') === '0')>Inactive</option></select></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-dark">Filter</button><a class="btn btn-outline-secondary" href="{{ route('admin.service-categories.index') }}">Reset</a></div>
        </div>
    </form>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Category</th><th>Parent</th><th>Services</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><div class="fw-semibold">{{ $category->name }}</div><div class="small text-muted">{{ $category->slug }}</div></td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td>{{ $category->services_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td><span class="badge {{ $category->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td><div class="d-flex justify-content-end gap-2">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.service-categories.show', $category) }}">View</a>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.service-categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.service-categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div><div class="card-body">{{ $categories->links() }}</div></div>
</div>
@endsection
