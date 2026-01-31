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
                $table->string('payment_method', 50)->default('cash')->change();
            });
        } else {
            // MySQL/PostgreSQL
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cash', 'card', 'e-wallet', 'bank_transfer', 'midtrans') DEFAULT 'cash'");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('payment_method', 50)->default('cash')->change();
            });
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cash', 'card', 'e-wallet', 'bank_transfer') DEFAULT 'cash'");
        }
    }
};
