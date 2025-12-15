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

            $table->unsignedBigInteger('bodycolor_id')->nullable()->default(null)->after('category_id');
            $table->unsignedBigInteger('shape_id')->nullable()->default(null)->after('bodycolor_id');
            $table->unsignedBigInteger('watt_id')->nullable()->default(null)->after('shape_id');
            $table->unsignedBigInteger('power_id')->nullable()->default(null)->after('watt_id');
            $table->unsignedBigInteger('surge_id')->nullable()->default(null)->after('power_id');
            $table->unsignedBigInteger('temparature_id')->nullable()->default(null)->after('surge_id');
            $table->unsignedBigInteger('size_id')->nullable()->default(null)->after('temparature_id');
            $table->unsignedBigInteger('quantity_type_id')->nullable()->default(null)->after('size_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
