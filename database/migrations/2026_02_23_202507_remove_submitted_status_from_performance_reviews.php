<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Resetăm înregistrările cu status 'submitted' la 'draft'
        DB::table('performance_reviews')
            ->where('status', 'submitted')
            ->update(['status' => 'draft']);

        // MODIFY COLUMN este specific MySQL; SQLite nu are ENUM și nu necesită modificare
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE performance_reviews MODIFY COLUMN status ENUM('draft', 'acknowledged') NOT NULL DEFAULT 'draft'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE performance_reviews MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged') NOT NULL DEFAULT 'draft'");
        }
    }
};