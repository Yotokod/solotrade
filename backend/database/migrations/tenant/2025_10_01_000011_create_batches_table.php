<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->string('batch_number')->unique();
            $table->string('lot_number')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('quantity_remaining')->default(0);
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('cost_per_unit', 15, 2)->nullable();
            $table->string('supplier_reference')->nullable();
            $table->enum('status', ['active', 'expired', 'recalled', 'depleted'])->default('active');
            $table->json('meta')->nullable();
            $table->timestamps();
            
            $table->index(['product_id', 'warehouse_id', 'status']);
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
