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
            Schema::dropIfExists('service_package_items');
            Schema::dropIfExists('service_packages');
            Schema::dropIfExists('pricing_plans');
            Schema::dropIfExists('services');
            Schema::dropIfExists('service_categories');
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('icon', 100)->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['parent_id', 'is_active']);
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('tagline', 255)->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('thumbnail')->nullable();
            $table->longText('description')->nullable();
            $table->json('highlights')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('technologies')->nullable();
            $table->decimal('starting_price', 12, 2)->nullable();
            $table->char('currency', 3)->default('INR');
            $table->unsignedSmallInteger('estimated_days')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'is_active']);
            $table->index(['is_active', 'is_featured']);
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180);
            $table->string('billing_type', 30)->default('one_time');
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->char('currency', 3)->default('INR');
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->unsignedSmallInteger('delivery_days')->nullable();
            $table->unsignedSmallInteger('revision_limit')->nullable();
            $table->boolean('unlimited_revisions')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['service_id', 'slug']);
            $table->index(['service_id', 'is_active']);
            $table->index(['is_active', 'is_featured']);
        });

        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('tagline', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->char('currency', 3)->default('INR');
            $table->string('billing_type', 30)->default('one_time');
            $table->json('features')->nullable();
            $table->unsignedSmallInteger('delivery_days')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'is_featured']);
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('service_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_package_id')->constrained('service_packages')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('pricing_plan_id')->nullable()->constrained('pricing_plans')->nullOnDelete();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('custom_price', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['service_package_id', 'service_id']);
            $table->index(['service_id', 'pricing_plan_id']);
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::dropIfExists('service_package_items');
            Schema::dropIfExists('service_packages');
            Schema::dropIfExists('pricing_plans');
            Schema::dropIfExists('services');
            Schema::dropIfExists('service_categories');
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
