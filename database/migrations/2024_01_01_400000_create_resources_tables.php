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
        // Resource Categories
        Schema::create('resource_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('resource_categories')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Resources (inventory items)
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->foreignId('category_id')->nullable()->constrained('resource_categories')->onDelete('set null');
            $table->text('description')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('min_quantity')->default(0);
            $table->string('unit')->default('buc');
            $table->string('location')->nullable();
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('RON');
            $table->enum('condition', ['new', 'good', 'fair', 'poor'])->default('good');
            $table->enum('status', ['available', 'in_use', 'maintenance', 'retired'])->default('available');
            $table->date('purchase_date')->nullable();
            $table->date('warranty_until')->nullable();
            $table->string('serial_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Resource Allocations
        Schema::create('resource_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained()->onDelete('cascade');
            $table->morphs('allocatable'); // Can be allocated to teams, projects, etc.
            $table->integer('quantity')->default(1);
            $table->date('allocated_from');
            $table->date('allocated_until')->nullable();
            $table->foreignId('allocated_by')->constrained('users')->onDelete('cascade');
            $table->text('purpose')->nullable();
            $table->enum('status', ['active', 'returned', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_allocations');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('resource_categories');
    }
};
