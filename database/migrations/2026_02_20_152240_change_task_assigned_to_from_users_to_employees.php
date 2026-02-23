<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old FK constraint
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
        });

        // Migrate existing user IDs to employee IDs (via employees.user_id)
        DB::statement('
            UPDATE tasks
            SET assigned_to = (
                SELECT e.id FROM employees e WHERE e.user_id = tasks.assigned_to AND e.deleted_at IS NULL LIMIT 1
            )
            WHERE assigned_to IS NOT NULL
        ');

        // Set to NULL any remaining that couldn't be mapped
        DB::statement('
            UPDATE tasks
            SET assigned_to = NULL
            WHERE assigned_to IS NOT NULL
            AND assigned_to NOT IN (SELECT id FROM employees WHERE deleted_at IS NULL)
        ');

        // Add new FK constraint to employees
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('assigned_to')->references('id')->on('employees')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
        });

        // Reverse: map employee IDs back to user IDs
        DB::statement('
            UPDATE tasks
            SET assigned_to = (
                SELECT e.user_id FROM employees e WHERE e.id = tasks.assigned_to AND e.deleted_at IS NULL LIMIT 1
            )
            WHERE assigned_to IS NOT NULL
        ');

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }
};