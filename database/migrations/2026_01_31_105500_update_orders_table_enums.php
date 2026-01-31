<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For MySQL, we need to use raw SQL to update enum columns reliably without losing data
        // or requiring additional dependencies like doctrine/dbal for enum changes.
        
        // Update payment_method enum to include 'midtrans'
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cash', 'card', 'e-wallet', 'bank_transfer', 'midtrans') DEFAULT 'cash'");
        
        // Update payment_status enum to include 'failed'
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'paid'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert payment_method enum
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cash', 'card', 'e-wallet', 'bank_transfer') DEFAULT 'cash'");
        
        // Revert payment_status enum
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'paid'");
    }
};
