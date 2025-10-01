<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->default('ecommerce'); // ecommerce, portfolio, promo, catalog
            $table->string('preview_image')->nullable();
            $table->longText('html_code');
            $table->longText('css_code')->nullable();
            $table->longText('js_code')->nullable();
            $table->string('framework')->default('tailwind'); // tailwind, bootstrap, custom
            $table->json('shortcodes')->nullable();
            $table->json('required_fields')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->integer('usage_count')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['category', 'is_active']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
