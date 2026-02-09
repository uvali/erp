<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Services offered by the Association
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['internal', 'external', 'both'])->default('internal');
            $table->enum('status', ['active', 'inactive', 'planned'])->default('active');
            $table->decimal('cost', 12, 2)->nullable();
            $table->string('currency', 3)->default('RON');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Platforms (Website, Social Media, Applications)
        Schema::create('platforms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['website', 'social_media', 'application', 'other']);
            $table->string('url')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->json('credentials')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Service Subscriptions (licenses, subscriptions)
        Schema::create('service_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('platform_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('provider');
            $table->text('description')->nullable();
            $table->decimal('cost', 12, 2);
            $table->string('currency', 3)->default('RON');
            $table->enum('billing_cycle', ['monthly', 'quarterly', 'yearly', 'one_time']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('next_billing_date')->nullable();
            $table->boolean('auto_renew')->default(true);
            $table->enum('status', ['active', 'cancelled', 'expired'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_subscriptions');
        Schema::dropIfExists('platforms');
        Schema::dropIfExists('services');
    }
};
