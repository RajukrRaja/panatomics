
@extends('layouts.admin')

@section('title', 'Invoice Details')

@section('content')
<div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>{{ $invoice->invoice_number }}</h2>
            <span class="badge bg-secondary">{{ ucfirst($invoice->status) }}</span>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">
                Back
            </a>

            @if(!in_array($invoice->status, ['paid', 'cancelled'], true))
                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-primary">
                    Edit
                </a>
            @endif

            <button type="button" onclick="window.print()" class="btn btn-outline-dark">
                Print
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5>Bill To</h5>
                    <h6>{{ $invoice->customer_name }}</h6>
                    <div>{{ $invoice->customer_email }}</div>
                    <div>{{ $invoice->customer_phone }}</div>
                    <div class="text-muted">{{ $invoice->customer_address }}</div>
                </div>

                <div class="col-md-6 text-md-end">
                    <h5>Invoice Details</h5>
                    <div>Invoice: {{ $invoice->invoice_number }}</div>
                    <div>Issue Date: {{ $invoice->issue_date?->format('d M Y') }}</div>
                    <div>Due Date: {{ $invoice->due_date?->format('d M Y') }}</div>
                    <div>Created By: {{ $invoice->creator?->name ?? 'System' }}</div>
                </div>
            </div>

            <hr>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>SKU</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Discount</th>
                            <th>Tax</th>
                            <th class="text-end">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->sku ?: '—' }}</td>
                                <td>{{ number_format((float) $item->quantity, 2) }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>{{ $invoice->currency }} {{ number_format((float) $item->discount_amount, 2) }}</td>
                                <td>
                                    {{ number_format((float) $item->tax_rate, 2) }}%
                                    ({{ $invoice->currency }} {{ number_format((float) $item->tax_amount, 2) }})
                                </td>
                                <td class="text-end">
                                    {{ $invoice->currency }} {{ number_format((float) $item->line_total, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <table class="table table-sm">
                        <tr>
                            <th>Subtotal</th>
                            <td class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->subtotal, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Discount</th>
                            <td class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->discount_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Tax</th>
                            <td class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->tax_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <th class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->total, 2) }}
                            </th>
                        </tr>
                        <tr>
                            <th>Amount Paid</th>
                            <td class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->amount_paid, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Balance Due</th>
                            <th class="text-end">
                                {{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}
                            </th>
                        </tr>
                    </table>
                </div>
            </div>

            @if($invoice->notes)
                <h6>Notes</h6>
                <p>{{ $invoice->notes }}</p>
            @endif

            @if($invoice->terms)
                <h6>Terms & Conditions</h6>
                <p>{{ $invoice->terms }}</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Payment History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Paid At</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_reference ?: '—' }}</td>
                                <td>{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                <td>{{ ucfirst($payment->status) }}</td>
                                <td>{{ $payment->paid_at?->format('d M Y, h:i A') ?? '—' }}</td>
                                <td>{{ $payment->recorder?->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No payments recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Status History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Previous Status</th>
                            <th>New Status</th>
                            <th>Remarks</th>
                            <th>Changed By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoice->statusHistories as $history)
                            <tr>
                                <td>{{ $history->old_status ? ucfirst($history->old_status) : '—' }}</td>
                                <td>{{ ucfirst($history->new_status) }}</td>
                                <td>{{ $history->remarks ?: '—' }}</td>
                                <td>{{ $history->changedBy?->name ?? 'System' }}</td>
                                <td>{{ $history->created_at?->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No status history available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mb-4">
        @if($invoice->status === 'draft')
            <form method="POST" action="{{ route('admin.invoices.mark-sent', $invoice) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-success"
                        onclick="return confirm('Mark this invoice as sent?')">
                    Mark as Sent
                </button>
            </form>
        @endif

        @if($invoice->status === 'sent' && (float) $invoice->balance_due > 0)
            <form method="POST" action="{{ route('admin.invoices.mark-paid', $invoice) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-success"
                        onclick="return confirm('Confirm full payment has actually been received?')">
                    Mark as Fully Paid
                </button>
            </form>
        @endif

        @if(!in_array($invoice->status, ['paid', 'cancelled'], true))
            <form method="POST"
                  action="{{ route('admin.invoices.destroy', $invoice) }}"
                  onsubmit="return confirm('Delete this invoice?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Delete Invoice</button>
            </form>
        @endif
    </div>
</div>

<style>
@media print {
    nav, aside, header, footer, .btn, form {
        display: none !important;
    }

    .container-fluid {
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection
