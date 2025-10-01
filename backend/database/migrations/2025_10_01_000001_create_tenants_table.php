<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subdomain')->unique();
            $table->string('domain')->nullable()->unique();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('logo')->nullable();
            $table->string('primary_color')->default('#3B82F6');
            $table->string('secondary_color')->default('#8B5CF6');
            $table->string('default_language')->default('fr');
            $table->json('available_languages')->default('["fr", "en"]');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('France');
            $table->string('currency')->default('EUR');
            $table->string('timezone')->default('Europe/Paris');
            $table->enum('status', ['active', 'suspended', 'trial', 'inactive'])->default('trial');
            $table->enum('plan', ['free', 'starter', 'professional', 'enterprise'])->default('free');
            $table->timestamp('trial_ends_at')->nullable();
            $table->json('config')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
