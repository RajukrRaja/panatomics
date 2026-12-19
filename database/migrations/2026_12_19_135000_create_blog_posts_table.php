<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug',180)->unique();
            $table->string('title',180);
            $table->string('excerpt',500);
            $table->longText('content');
            $table->string('category',100);
            $table->string('category_slug',100)->index();
            $table->json('tags')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('image_alt',180)->nullable();
            $table->string('meta_title',100)->nullable();
            $table->string('meta_description',200)->nullable();
            $table->string('focus_keyword',150)->nullable();
            $table->string('status',20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('noindex')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status','published_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('blog_posts'); }
};
