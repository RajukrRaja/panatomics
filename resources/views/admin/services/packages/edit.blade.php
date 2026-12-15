@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4"><div class="mb-4"><a href="{{ route('admin.service-packages.index') }}">← Packages</a><h1 class="h3 mt-2">Edit Service Package</h1></div>
@include('admin.services.partials.alerts')
<form method="POST" action="{{ route('admin.service-packages.update', $servicePackage) }}">@csrf @method('PUT')
@include('admin.services.packages.partials.form', ['servicePackage' => $servicePackage, 'submitLabel' => 'Save Changes'])
</form></div>
@endsection
