

@extends('layouts.admin')

@section('title', 'Edit Invoice')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2>Edit Invoice {{ $invoice->invoice_number }}</h2>
        <p class="text-muted mb-0">Update invoice details and items.</p>
    </div>

    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.invoices.partials.form')
    </form>
</div>
@endsection
