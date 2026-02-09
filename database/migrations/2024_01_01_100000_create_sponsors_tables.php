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
        // Supporter Types (Sponsor principal, Sponsor secundar, Partener, Donator individual)
        Schema::create('supporter_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('priority')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Sponsors table
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->foreignId('supporter_type_id')->constrained()->onDelete('restrict');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('fiscal_code')->nullable();
            $table->string('registration_number')->nullable();
            $table->text('notes')->nullable();
            $table->string('logo_path')->nullable();
            $table->date('partnership_start')->nullable();
            $table->date('partnership_end')->nullable();
            $table->enum('status', ['active', 'inactive', 'pending'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        // Sponsor Contacts
        Schema::create('sponsor_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsor_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Communication History
        Schema::create('sponsor_communications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsor_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['email', 'phone', 'meeting', 'other']);
            $table->string('subject');
            $table->text('content')->nullable();
            $table->datetime('communication_date');
            $table->text('outcome')->nullable();
            $table->datetime('follow_up_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsor_communications');
        Schema::dropIfExists('sponsor_contacts');
        Schema::dropIfExists('sponsors');
        Schema::dropIfExists('supporter_types');
    }
};
