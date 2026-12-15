
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <a
                href="{{ route('admin.pricing-plans.index') }}"
                class="text-decoration-none small"
            >
                <i class="fa-solid fa-arrow-left me-1"></i>
                Pricing Plans
            </a>

            <h1 class="h3 fw-bold mt-2 mb-1">Create Pricing Plan</h1>

            <p class="text-muted mb-0">
                Create a pricing package for your service.
            </p>
        </div>
    </div>

    @include('admin.services.partials.alerts')

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">Please fix the following errors:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.pricing-plans.store') }}"
    >
        @csrf

        @include('admin.services.pricing-plans.partials.form', [
            'plan' => null,
            'services' => $services,
            'selectedServiceId' => $selectedServiceId,
            'submitLabel' => 'Create Plan'
        ])
    </form>
</div>
@endsection
