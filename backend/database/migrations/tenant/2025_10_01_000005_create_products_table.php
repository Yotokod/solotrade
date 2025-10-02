<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->longText('description_long')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('model')->nullable();
            $table->json('tags')->nullable();
            $table->json('attributes')->nullable();
            
            // Pricing
            $table->decimal('price_retail', 15, 2)->default(0);
            $table->decimal('price_reseller', 15, 2)->default(0);
            $table->decimal('price_promo', 15, 2)->nullable();
            $table->timestamp('promo_start')->nullable();
            $table->timestamp('promo_end')->nullable();
            $table->string('currency')->default('EUR');
            $table->decimal('cost_price', 15, 2)->default(0);
            
            // Physical properties
            $table->decimal('weight', 10, 3)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->string('weight_unit')->default('kg');
            $table->string('dimension_unit')->default('cm');
            
            // Identifiers
            $table->string('barcode')->nullable();
            $table->string('ean')->nullable();
            $table->string('upc')->nullable();
            $table->string('isbn')->nullable();
            
            // Stock management
            $table->boolean('track_stock')->default(true);
            $table->enum('track_by', ['unit', 'lot', 'serial'])->default('unit');
            $table->integer('low_stock_threshold')->default(10);
            $table->integer('optimal_stock_level')->nullable();
            $table->integer('max_stock_level')->nullable();
            
            // SEO & Meta
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            
            // Status
            $table->enum('status', ['active', 'draft', 'archived', 'out_of_stock'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_new')->default(false);
            $table->boolean('allow_backorder')->default(false);
            
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['status', 'is_featured']);
            $table->index('category_id');
            $table->index('brand_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
