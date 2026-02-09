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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsor_id')->constrained()->onDelete('cascade');
            $table->string('contract_number')->unique();
            $table->string('title');
            $table->enum('type', ['sponsorship', 'donation']);
            $table->decimal('total_value', 12, 2)->nullable();
            $table->string('currency', 3)->default('RON');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('payment_schedule', ['one_time', 'monthly', 'quarterly', 'yearly', 'custom'])->default('one_time');
            $table->integer('installments')->nullable();
            $table->enum('status', ['draft', 'pending_signature', 'active', 'completed', 'cancelled', 'expired'])->default('draft');
            $table->text('description')->nullable();
            $table->text('terms')->nullable();
            $table->text('association_obligations')->nullable();
            $table->text('sponsor_obligations')->nullable();
            $table->string('document_path')->nullable();
            $table->date('signed_date')->nullable();
            $table->string('signed_by')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });

        // Add contract_id to contributions
        Schema::table('contributions', function (Blueprint $table) {
            $table->foreignId('contract_id')->nullable()->after('sponsor_id')->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contributions', function (Blueprint $table) {
            $table->dropForeign(['contract_id']);
            $table->dropColumn('contract_id');
        });

        Schema::dropIfExists('contracts');
    }
};
