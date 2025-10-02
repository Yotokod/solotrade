<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(false);
            $table->json('field_mappings')->nullable(); // Maps shortcodes to actual data
            $table->json('custom_data')->nullable(); // Additional custom fields
            $table->longText('custom_html')->nullable(); // Customized HTML if edited
            $table->longText('custom_css')->nullable();
            $table->longText('custom_js')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_templates');
    }
};
