<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Fix orphan contracts where sponsor_id references a soft-deleted or non-existent sponsor.
     * Restore soft-deleted sponsors that still have active contracts.
     * Change the foreign key constraint from ON DELETE CASCADE to ON DELETE SET NULL,
     * so that deleting a sponsor sets the contract's sponsor_id to NULL instead of
     * silently deleting the contract.
     */
    public function up(): void
    {
        // Restore soft-deleted sponsors that have contracts referencing them
        DB::statement('
            UPDATE sponsors
            SET deleted_at = NULL, status = \'inactive\'
            WHERE deleted_at IS NOT NULL
              AND id IN (SELECT DISTINCT sponsor_id FROM contracts WHERE sponsor_id IS NOT NULL AND deleted_at IS NULL)
        ');

        // Set sponsor_id to NULL for any contracts referencing truly non-existent sponsors
        DB::statement('
            UPDATE contracts
            SET sponsor_id = NULL
            WHERE sponsor_id IS NOT NULL
              AND sponsor_id NOT IN (SELECT id FROM sponsors)
        ');

        // Drop the existing foreign key and re-create with ON DELETE SET NULL
        Schema::table('contracts', function (Blueprint $table) {
            $table->foreignId('sponsor_id')->nullable()->change();
        });

        Schema::table('contracts', function (Blueprint $table) {
            $table->dropForeign(['sponsor_id']);
            $table->foreign('sponsor_id')
                  ->references('id')
                  ->on('sponsors')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropForeign(['sponsor_id']);
            $table->foreign('sponsor_id')
                  ->references('id')
                  ->on('sponsors')
                  ->onDelete('cascade');
        });
    }
};