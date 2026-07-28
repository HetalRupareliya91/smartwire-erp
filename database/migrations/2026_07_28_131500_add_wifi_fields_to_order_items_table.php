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
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'is_wifi')) {
                $table->boolean('is_wifi')->default(0)->after('branch_id');
            }
            if (!Schema::hasColumn('order_items', 'wifi_price')) {
                $table->decimal('wifi_price', 10, 2)->default(0.00)->after('is_wifi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('is_wifi');
            $table->dropColumn('wifi_price');
        });
    }
};
