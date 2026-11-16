<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ALTER ... MODIFY COLUMN est propre à MySQL (les tests tournent sur SQLite)
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'processing', 'on-hold', 'shipped', 'completed', 'cancelled', 'refunded', 'failed') DEFAULT 'pending'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'processing', 'on-hold', 'completed', 'cancelled', 'refunded', 'failed') DEFAULT 'pending'");
    }
};
