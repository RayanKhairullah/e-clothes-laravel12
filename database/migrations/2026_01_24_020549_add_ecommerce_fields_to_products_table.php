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
        Schema::table('products', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
            $table->text('size_chart')->nullable()->after('description');
            $table->string('material')->nullable()->after('size_chart');
            $table->text('care_instructions')->nullable()->after('material');
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->integer('views')->default(0)->after('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'images',
                'size_chart',
                'material',
                'care_instructions',
                'is_featured',
                'views',
            ]);
        });
    }
};
