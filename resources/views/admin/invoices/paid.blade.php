
@extends('layouts.admin')

@section('title', 'Paid Invoices')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Paid Invoices</h2>
            <p class="text-muted mb-0">Invoices with fully settled balances.</p>
        </div>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">
            All Invoices
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Issue Date</th>
                            <th>Paid Date</th>
                            <th>Total</th>
                            <th>Amount Received</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>
                                    {{ $invoice->customer_name }}
                                    <div class="small text-muted">{{ $invoice->customer_email }}</div>
                                </td>
                                <td>{{ $invoice->issue_date?->format('d M Y') }}</td>
                                <td>{{ $invoice->paid_at?->format('d M Y') ?? '—' }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $invoice->total, 2) }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $invoice->amount_paid, 2) }}</td>
                                <td>
                                    <a href="{{ route('admin.invoices.show', $invoice) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View Invoice
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No paid invoices found.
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
