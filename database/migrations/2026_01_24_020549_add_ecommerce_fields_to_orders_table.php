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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('customer_email')->nullable()->after('customer_name');
            $table->string('customer_phone')->nullable()->after('customer_email');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('discount');
            $table->enum('order_type', ['online', 'offline'])->default('offline')->after('status');
            $table->integer('loyalty_points_earned')->default(0)->after('order_type');
            $table->integer('loyalty_points_used')->default(0)->after('loyalty_points_earned');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn([
                'customer_id',
                'customer_email',
                'customer_phone',
                'shipping_cost',
                'order_type',
                'loyalty_points_earned',
                'loyalty_points_used',
            ]);
        });
    }
};
