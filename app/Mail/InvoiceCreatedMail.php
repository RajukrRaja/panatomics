<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Invoice $invoice,
        public string $invoiceUrl
    ) {}

    public function build()
    {
        return $this
            ->subject('Invoice ' . $this->invoice->invoice_number)
            ->view('emails.invoices.created');
    }
}
