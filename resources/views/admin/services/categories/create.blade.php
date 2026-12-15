@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4"><div class="mb-4"><a href="{{ route('admin.service-categories.index') }}">← Categories</a><h1 class="h3 mt-2">Create Category</h1></div>
@include('admin.services.partials.alerts')
<form method="POST" action="{{ route('admin.service-categories.store') }}">@csrf
@include('admin.services.categories.partials.form', ['serviceCategory' => null, 'submitLabel' => 'Create Category'])
</form></div>
@endsection
