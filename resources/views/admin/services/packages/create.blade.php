@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4"><div class="mb-4"><a href="{{ route('admin.service-packages.index') }}">← Packages</a><h1 class="h3 mt-2">Create Service Package</h1></div>
@include('admin.services.partials.alerts')
<form method="POST" action="{{ route('admin.service-packages.store') }}">@csrf
@include('admin.services.packages.partials.form', ['servicePackage' => null, 'submitLabel' => 'Create Package'])
</form></div>
@endsection
