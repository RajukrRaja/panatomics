

@extends('layouts.admin')

@section('title', 'Pending Invoices')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Pending Invoices</h2>
            <p class="text-muted mb-0">
                {{ $pendingInvoiceCount }} invoices awaiting payment.
            </p>
        </div>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">
            All Invoices
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Due Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance Due</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.invoices.show', $invoice) }}">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>
                                <td>
                                    {{ $invoice->customer_name }}
                                    <div class="small text-muted">{{ $invoice->customer_email }}</div>
                                </td>
                                <td>{{ $invoice->due_date?->format('d M Y') }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $invoice->total, 2) }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $invoice->amount_paid, 2) }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}"
                                           class="btn btn-sm btn-outline-primary">View</a>

                                        <form method="POST"
                                              action="{{ route('admin.invoices.mark-paid', $invoice) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success"
                                                    onclick="return confirm('Confirm full payment has been received?')">
                                                Mark Paid
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No pending invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
