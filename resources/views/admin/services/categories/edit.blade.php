@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4"><div class="mb-4"><a href="{{ route('admin.service-categories.index') }}">← Categories</a><h1 class="h3 mt-2">Edit Category</h1></div>
@include('admin.services.partials.alerts')
<form method="POST" action="{{ route('admin.service-categories.update', $serviceCategory) }}">@csrf @method('PUT')
@include('admin.services.categories.partials.form', ['serviceCategory' => $serviceCategory, 'submitLabel' => 'Save Changes'])
</form></div>
@endsection
