@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><a href="{{ route('admin.service-packages.index') }}">← Packages</a><h1 class="h3 mt-2">{{ $servicePackage->name }}</h1></div><a href="{{ route('admin.service-packages.edit', $servicePackage) }}" class="btn btn-primary">Edit Package</a></div>
    <div class="row g-4"><div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body p-4">
        <div class="d-flex gap-2 mb-3"><span class="badge {{ $servicePackage->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $servicePackage->is_active ? 'Active' : 'Inactive' }}</span>@if($servicePackage->is_featured)<span class="badge text-bg-warning">Featured</span>@endif</div>
        <p class="text-muted">{{ $servicePackage->tagline }}</p><div>{!! nl2br(e($servicePackage->description)) !!}</div>
        <h2 class="h5 mt-4">Package features</h2><ul>@forelse((array) $servicePackage->features as $feature)<li>{{ $feature }}</li>@empty<li class="text-muted">No features listed.</li>@endforelse</ul>
        <h2 class="h5 mt-4">Included services</h2>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Service</th><th>Pricing plan</th><th>Qty</th><th>Custom price</th></tr></thead><tbody>
        @forelse($servicePackage->items as $item)<tr><td>{{ $item->service?->name ?? 'Unavailable service' }}@if($item->notes)<div class="small text-muted">{{ $item->notes }}</div>@endif</td><td>{{ $item->pricingPlan?->name ?? '—' }}</td><td>{{ $item->quantity }}</td><td>{{ $item->custom_price !== null ? $servicePackage->currency.' '.number_format((float) $item->custom_price, 2) : '—' }}</td></tr>
        @empty<tr><td colspan="4" class="text-muted text-center py-4">No services included.</td></tr>@endforelse
        </tbody></table></div>
    </div></div></div>
    <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h6">Package details</h2><div class="display-6 fw-semibold">{{ $servicePackage->currency }} {{ number_format((float) $servicePackage->price, 2) }}</div><p class="text-muted">{{ ucfirst(str_replace('_', ' ', $servicePackage->billing_type)) }}</p><hr><p><strong>Delivery:</strong> {{ $servicePackage->delivery_days ? $servicePackage->delivery_days.' days' : '—' }}</p><p><strong>Slug:</strong> <span class="text-break">{{ $servicePackage->slug }}</span></p></div></div></div></div>
</div>
@endsection
