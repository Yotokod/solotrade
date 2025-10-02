<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['income', 'expense', 'transfer'])->default('income');
            $table->string('category')->nullable(); // 'sale', 'purchase', 'refund', 'fee', etc.
            $table->decimal('amount', 15, 2);
            $table->string('currency')->default('EUR');
            $table->string('account')->nullable(); // Bank account, cash, etc.
            $table->text('description')->nullable();
            $table->date('transaction_date');
            $table->string('reference_type')->nullable(); // order, payment, invoice, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['type', 'transaction_date']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('transaction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
