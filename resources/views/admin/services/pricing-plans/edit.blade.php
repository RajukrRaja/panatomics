@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4"><div class="mb-4"><a href="{{ route('admin.pricing-plans.index') }}">← Pricing Plans</a><h1 class="h3 mt-2">Edit Pricing Plan</h1></div>
@include('admin.services.partials.alerts')
<form method="POST" action="{{ route('admin.pricing-plans.update', $plan) }}">@csrf @method('PUT')
@include('admin.services.pricing-plans.partials.form', ['plan' => $plan, 'submitLabel' => 'Save Changes'])
</form></div>
@endsection
