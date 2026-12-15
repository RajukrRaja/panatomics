@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.services.index') }}" class="text-decoration-none">← Services</a>
        <h1 class="h3 mt-2 mb-0">Create Service</h1>
    </div>
    @include('admin.services.partials.alerts')
    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf
        @include('admin.services.partials.service-form', ['service' => null, 'submitLabel' => 'Create Service'])
    </form>
</div>
@endsection
