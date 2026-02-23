<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'birth_date',
                'cnp',
                'end_date',
                'salary',
                'currency',
                'hours_per_week',
                'skills',
                'notes',
                'photo_path',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('address')->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('address');
            $table->string('cnp', 13)->nullable()->after('birth_date');
            $table->date('end_date')->nullable()->after('hire_date');
            $table->decimal('salary', 10, 2)->nullable()->after('end_date');
            $table->string('currency', 3)->default('RON')->after('salary');
            $table->integer('hours_per_week')->nullable()->after('contract_type');
            $table->text('skills')->nullable()->after('status');
            $table->text('notes')->nullable()->after('skills');
            $table->string('photo_path')->nullable()->after('notes');
        });
    }
};