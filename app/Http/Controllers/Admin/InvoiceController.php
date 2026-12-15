<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceCreatedMail;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\InvoiceStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query()
            ->with('creator')
            ->withCount(['items', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('issue_date', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('issue_date', '<=', $request->input('to_date'));
        }

        $invoices = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalInvoices = Invoice::count();
        $totalAmount = Invoice::sum('total');
        $totalPaid = Invoice::sum('amount_paid');

        $totalPending = Invoice::where('balance_due', '>', 0)
            ->where('status', 'sent')
            ->sum('balance_due');

        $pendingInvoiceCount = Invoice::where('status', 'sent')
            ->where('balance_due', '>', 0)
            ->count();

        $paidInvoiceCount = Invoice::where('status', 'paid')->count();

        return view('admin.invoices.index', compact(
            'invoices',
            'totalInvoices',
            'totalAmount',
            'totalPaid',
            'totalPending',
            'pendingInvoiceCount',
            'paidInvoiceCount'
        ));
    }

    public function create()
    {
        return view('admin.invoices.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateInvoice($request);

        DB::transaction(function () use ($validated, &$invoice) {
            $items = $validated['items'];
            unset($validated['items']);

            $subtotal = 0;
            $discountAmount = 0;
            $taxAmount = 0;

            foreach ($items as $item) {
                $base = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
                $discount = round((float) ($item['discount_amount'] ?? 0), 2);
                $taxableAmount = max(0, $base - $discount);
                $tax = round($taxableAmount * (float) ($item['tax_rate'] ?? 0) / 100, 2);

                $subtotal += $base;
                $discountAmount += $discount;
                $taxAmount += $tax;
            }

            $total = round($subtotal - $discountAmount + $taxAmount, 2);

            $invoice = Invoice::create([
                ...$validated,
                'invoice_number' => $this->generateInvoiceNumber(),
                'public_token' => Str::random(64),
                'currency' => $validated['currency'] ?? 'INR',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'amount_paid' => 0,
                'balance_due' => $total,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                $base = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
                $discount = round((float) ($item['discount_amount'] ?? 0), 2);
                $taxableAmount = max(0, $base - $discount);
                $tax = round($taxableAmount * (float) ($item['tax_rate'] ?? 0) / 100, 2);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $item['description'],
                    'sku' => $item['sku'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => $discount,
                    'tax_rate' => $item['tax_rate'] ?? 0,
                    'tax_amount' => $tax,
                    'line_total' => round($taxableAmount + $tax, 2),
                ]);
            }

            InvoiceStatusHistory::create([
                'invoice_id' => $invoice->id,
                'old_status' => null,
                'new_status' => 'draft',
                'remarks' => 'Invoice created',
                'changed_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load([
            'creator',
            'items',
            'payments.recorder',
            'statusHistories.changedBy',
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('error', 'Paid or cancelled invoices cannot be edited.');
        }

        $invoice->load('items');

        return view('admin.invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('error', 'Paid or cancelled invoices cannot be edited.');
        }

        $validated = $this->validateInvoice($request);

        DB::transaction(function () use ($validated, $invoice) {
            $items = $validated['items'];
            unset($validated['items']);

            $subtotal = 0;
            $discountAmount = 0;
            $taxAmount = 0;

            foreach ($items as $item) {
                $base = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
                $discount = round((float) ($item['discount_amount'] ?? 0), 2);
                $taxableAmount = max(0, $base - $discount);
                $tax = round($taxableAmount * (float) ($item['tax_rate'] ?? 0) / 100, 2);

                $subtotal += $base;
                $discountAmount += $discount;
                $taxAmount += $tax;
            }

            $total = round($subtotal - $discountAmount + $taxAmount, 2);
            $amountPaid = (float) $invoice->amount_paid;

            if ($total < $amountPaid) {
                abort(422, 'Invoice total cannot be less than the amount already paid.');
            }

            $oldStatus = $invoice->status;

            $invoice->update([
                ...$validated,
                'currency' => $validated['currency'] ?? $invoice->currency ?? 'INR',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'amount_paid' => $amountPaid,
                'balance_due' => round($total - $amountPaid, 2),
            ]);

            $invoice->items()->delete();

            foreach ($items as $item) {
                $base = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
                $discount = round((float) ($item['discount_amount'] ?? 0), 2);
                $taxableAmount = max(0, $base - $discount);
                $tax = round($taxableAmount * (float) ($item['tax_rate'] ?? 0) / 100, 2);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $item['description'],
                    'sku' => $item['sku'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => $discount,
                    'tax_rate' => $item['tax_rate'] ?? 0,
                    'tax_amount' => $tax,
                    'line_total' => round($taxableAmount + $tax, 2),
                ]);
            }

            if ($oldStatus !== $invoice->status) {
                InvoiceStatusHistory::create([
                    'invoice_id' => $invoice->id,
                    'old_status' => $oldStatus,
                    'new_status' => $invoice->status,
                    'remarks' => 'Invoice updated',
                    'changed_by' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->payments()->where('status', 'completed')->exists()) {
            return redirect()
                ->route('admin.invoices.index')
                ->with('error', 'Invoices with completed payments cannot be deleted.');
        }

        $invoice->delete();

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }

    public function pending()
    {
        $invoices = Invoice::with('creator')
            ->where('status', 'sent')
            ->where('balance_due', '>', 0)
            ->latest()
            ->paginate(15);

        $pendingInvoiceCount = Invoice::where('status', 'sent')
            ->where('balance_due', '>', 0)
            ->count();

        return view('admin.invoices.pending', compact(
            'invoices',
            'pendingInvoiceCount'
        ));
    }

    public function paid()
    {
        $invoices = Invoice::with('creator')
            ->where('status', 'paid')
            ->latest()
            ->paginate(15);

        return view('admin.invoices.paid', compact('invoices'));
    }

    public function markSent(Invoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Only draft invoices can be marked as sent.');
        }

        DB::transaction(function () use ($invoice) {
            $oldStatus = $invoice->status;

            $invoice->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            InvoiceStatusHistory::create([
                'invoice_id' => $invoice->id,
                'old_status' => $oldStatus,
                'new_status' => 'sent',
                'remarks' => 'Invoice marked as sent',
                'changed_by' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Invoice marked as sent.');
    }

    public function sendEmail(Invoice $invoice)
    {
        if (!$invoice->customer_email) {
            return back()->with('error', 'Client email address is missing.');
        }

        if (in_array($invoice->status, ['paid', 'cancelled'], true)) {
            return back()->with('error', 'Paid or cancelled invoices cannot be emailed for payment.');
        }

        if (!$invoice->public_token) {
            $invoice->public_token = Str::random(64);
            $invoice->save();
        }

        $invoiceUrl = route('public.invoices.show', [
            'token' => $invoice->public_token,
        ]);

        try {
            Mail::to($invoice->customer_email)
                ->send(new InvoiceCreatedMail($invoice->load('items'), $invoiceUrl));

            if ($invoice->status === 'draft') {
                DB::transaction(function () use ($invoice) {
                    $oldStatus = $invoice->status;

                    $invoice->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                    InvoiceStatusHistory::create([
                        'invoice_id' => $invoice->id,
                        'old_status' => $oldStatus,
                        'new_status' => 'sent',
                        'remarks' => 'Invoice emailed to ' . $invoice->customer_email,
                        'changed_by' => auth()->id(),
                    ]);
                });
            }

            return back()->with('success', 'Invoice email sent successfully.');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Email could not be sent. Check your SMTP settings.');
        }
    }

    public function markPaid(Invoice $invoice)
    {
        if ($invoice->status === 'cancelled') {
            return back()->with('error', 'Cancelled invoices cannot be marked as paid.');
        }

        if ((float) $invoice->balance_due <= 0) {
            return back()->with('error', 'This invoice is already fully paid.');
        }

        DB::transaction(function () use ($invoice) {
            $invoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((float) $invoice->balance_due <= 0) {
                return;
            }

            $oldStatus = $invoice->status;
            $paymentAmount = (float) $invoice->balance_due;

            InvoicePayment::create([
                'invoice_id' => $invoice->id,
                'payment_reference' => 'MANUAL-' . Str::upper(Str::random(10)),
                'amount' => $paymentAmount,
                'currency' => $invoice->currency ?? 'INR',
                'payment_method' => 'other',
                'status' => 'completed',
                'paid_at' => now(),
                'notes' => 'Invoice marked as fully paid manually',
                'recorded_by' => auth()->id(),
            ]);

            $invoice->update([
                'amount_paid' => (float) $invoice->amount_paid + $paymentAmount,
                'balance_due' => 0,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            InvoiceStatusHistory::create([
                'invoice_id' => $invoice->id,
                'old_status' => $oldStatus,
                'new_status' => 'paid',
                'remarks' => 'Invoice marked as fully paid',
                'changed_by' => auth()->id(),
            ]);
        });

        return back()->with('success', 'Invoice marked as paid.');
    }

    private function validateInvoice(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_address' => ['nullable', 'string', 'max:5000'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'currency' => ['nullable', 'string', 'size:3'],
            'notes' => ['nullable', 'string', 'max:10000'],
            'terms' => ['nullable', 'string', 'max:10000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:1000'],
            'items.*.sku' => ['nullable', 'string', 'max:100'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Invoice::where('invoice_number', $number)->exists());

        return $number;
    }
}
