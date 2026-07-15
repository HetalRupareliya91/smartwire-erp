<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHomeQuotationColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'sale_type')) {
                $table->string('sale_type')->nullable();
            }
            if (!Schema::hasColumn('orders', 'quotation_number')) {
                $table->string('quotation_number')->nullable();
            }
            if (!Schema::hasColumn('orders', 'quotation_source')) {
                $table->string('quotation_source')->nullable();
            }
            if (!Schema::hasColumn('orders', 'configurator_type')) {
                $table->string('configurator_type')->nullable();
            }
            if (!Schema::hasColumn('orders', 'is_home_quotation')) {
                $table->boolean('is_home_quotation')->default(0);
            }
            if (!Schema::hasColumn('orders', 'configuration_json')) {
                $table->json('configuration_json')->nullable();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'config_discount_perc')) {
                $table->decimal('config_discount_perc', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'config_discount_amt')) {
                $table->decimal('config_discount_amt', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'configuration_json')) {
                $table->json('configuration_json')->nullable();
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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'sale_type',
                'quotation_number',
                'quotation_source',
                'configurator_type',
                'is_home_quotation',
                'configuration_json'
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'config_discount_perc',
                'config_discount_amt',
                'configuration_json'
            ]);
        });
    }
}
