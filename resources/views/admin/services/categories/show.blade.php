@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><a href="{{ route('admin.service-categories.index') }}">← Categories</a><h1 class="h3 mt-2">{{ $serviceCategory->name }}</h1></div><a class="btn btn-primary" href="{{ route('admin.service-categories.edit', $serviceCategory) }}">Edit Category</a></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <p>{{ $serviceCategory->description ?: 'No description.' }}</p>
        <p><strong>Slug:</strong> {{ $serviceCategory->slug }}</p>
        <p><strong>Parent:</strong> {{ $serviceCategory->parent?->name ?? 'None' }}</p>
        <h2 class="h5 mt-4">Child categories</h2>
        <ul>@forelse($serviceCategory->children as $child)<li><a href="{{ route('admin.service-categories.show', $child) }}">{{ $child->name }}</a></li>@empty<li class="text-muted">No child categories.</li>@endforelse</ul>
        <h2 class="h5 mt-4">Services</h2>
        <ul>@forelse($serviceCategory->services as $service)<li><a href="{{ route('admin.services.show', $service) }}">{{ $service->name }}</a></li>@empty<li class="text-muted">No services in this category.</li>@endforelse</ul>
    </div></div>
</div>
@endsection
