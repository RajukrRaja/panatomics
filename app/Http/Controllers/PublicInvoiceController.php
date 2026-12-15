<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class PublicInvoiceController extends Controller
{
    public function show(string $token)
    {
        $invoice = Invoice::with('items')
            ->where('public_token', $token)
            ->firstOrFail();

        if (in_array($invoice->status, ['cancelled', 'draft'], true)) {
            abort(404);
        }

        return view('public-invoices.show', compact('invoice'));
    }
}
