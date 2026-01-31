<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // For SQLite, we need to recreate the table
        // For MySQL, we can use ALTER TABLE
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN for ENUM, so we change to string
            Schema::table('orders', function (Blueprint $table) {
                $table->string('status', 50)->default('completed')->change();
            });
        } else {
            // MySQL/PostgreSQL - Add 'pending' to status ENUM
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'processing', 'completed', 'cancelled', 'refunded') DEFAULT 'completed'");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('status', 50)->default('completed')->change();
            });
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('completed', 'cancelled', 'refunded') DEFAULT 'completed'");
        }
    }
};
