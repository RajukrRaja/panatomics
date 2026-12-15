
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Existing Invoice Tables
        |--------------------------------------------------------------------------
        | Warning: Existing invoice data will be permanently deleted.
        */

        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('invoice_status_histories');
            Schema::dropIfExists('invoice_payments');
            Schema::dropIfExists('invoice_items');
            Schema::dropIfExists('invoices');
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        /*
        |--------------------------------------------------------------------------
        | 1. Invoices Table
        |--------------------------------------------------------------------------
        */

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Invoice identification
            $table->string('invoice_number')->unique();

            // Customer billing details
            $table->string('customer_name');
            $table->string('customer_company')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->text('customer_address')->nullable();
            $table->string('customer_tax_number')->nullable();

            // Invoice dates
            $table->date('issue_date');
            $table->date('due_date');

            // Currency and financial summary
            $table->string('currency', 3)->default('INR');

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);

            $table->decimal('amount_paid', 14, 2)->default(0);
            $table->decimal('balance_due', 14, 2)->default(0);

            // Invoice status
            $table->enum('status', [
                'draft',
                'sent',
                'paid',
                'cancelled',
            ])->default('draft');

            // Additional information
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();

            // Invoice creator
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Lifecycle timestamps
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'due_date']);
            $table->index('customer_email');
            $table->index('issue_date');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Invoice Items Table
        |--------------------------------------------------------------------------
        */

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            $table->string('description');
            $table->string('sku')->nullable();

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('line_total', 14, 2)->default(0);

            $table->timestamps();

            $table->index('invoice_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Invoice Payments Table
        |--------------------------------------------------------------------------
        */

        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            $table->string('payment_reference')->nullable();

            $table->decimal('amount', 14, 2);
            $table->string('currency', 3)->default('INR');

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'upi',
                'card',
                'cheque',
                'other',
            ])->default('other');

            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'refunded',
            ])->default('completed');

            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['invoice_id', 'status']);
            $table->index('payment_reference');
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Invoice Status History Table
        |--------------------------------------------------------------------------
        */

        Schema::create('invoice_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            $table->string('old_status')->nullable();
            $table->string('new_status');

            $table->text('remarks')->nullable();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['invoice_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('invoice_status_histories');
            Schema::dropIfExists('invoice_payments');
            Schema::dropIfExists('invoice_items');
            Schema::dropIfExists('invoices');
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
