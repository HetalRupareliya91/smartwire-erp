<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCurtainFieldsToOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('conf_curtain_motor')->nullable();
            $table->string('conf_curtain_type')->nullable();
            $table->string('conf_curtain_capacity')->nullable();
            $table->string('conf_curtain_track_type')->nullable();
            $table->string('conf_track_size')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn([
                'conf_curtain_motor',
                'conf_curtain_type',
                'conf_curtain_capacity',
                'conf_curtain_track_type',
                'conf_track_size'
            ]);
        });
    }
}
