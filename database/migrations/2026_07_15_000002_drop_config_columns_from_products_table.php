<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropConfigColumnsFromProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'config_series')) {
                $table->dropColumn('config_series');
            }
            if (Schema::hasColumn('products', 'config_material')) {
                $table->dropColumn('config_material');
            }
            if (Schema::hasColumn('products', 'config_module')) {
                $table->dropColumn('config_module');
            }
            if (Schema::hasColumn('products', 'config_child_module')) {
                $table->dropColumn('config_child_module');
            }
            if (Schema::hasColumn('products', 'config_socket')) {
                $table->dropColumn('config_socket');
            }
            if (Schema::hasColumn('products', 'config_color')) {
                $table->dropColumn('config_color');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('config_series')->nullable();
            $table->string('config_material')->nullable();
            $table->string('config_module')->nullable();
            $table->string('config_child_module')->nullable();
            $table->string('config_socket')->nullable();
            $table->string('config_color')->nullable();
        });
    }
}
