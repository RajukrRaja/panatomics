<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('lead_status_histories');
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        Schema::create('lead_status_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('lead_id');

            $table->unsignedBigInteger('from_status_id')->nullable();
            $table->unsignedBigInteger('to_status_id');

            $table->unsignedBigInteger('changed_by')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamp('changed_at')->useCurrent();

            $table->timestamps();

            $table->index('lead_id');
            $table->index('to_status_id');
            $table->index('changed_at');

            $table->foreign('lead_id')
                ->references('id')
                ->on('leads')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('lead_status_histories');
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
