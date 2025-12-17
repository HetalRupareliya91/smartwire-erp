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
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('enable_sales_thank_you')->default(0)->after('favicon');
            $table->text('sales_thank_you_message')->nullable()->after('enable_sales_thank_you');
            $table->boolean('enable_quotation_thank_you')->default(0)->after('sales_thank_you_message');
            $table->text('quotation_thank_you_message')->nullable()->after('enable_quotation_thank_you');
            $table->boolean('enable_invoice_thank_you')->default(0)->after('quotation_thank_you_message');
            $table->text('invoice_thank_you_message')->nullable()->after('enable_invoice_thank_you');
            $table->boolean('enable_delivery_thank_you')->default(0)->after('invoice_thank_you_message');
            $table->text('delivery_thank_you_message')->nullable()->after('enable_delivery_thank_you');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'enable_sales_thank_you',
                'sales_thank_you_message',
                'enable_quotation_thank_you',
                'quotation_thank_you_message',
                'enable_invoice_thank_you',
                'invoice_thank_you_message',
                'enable_delivery_thank_you',
                'delivery_thank_you_message'
            ]);
        });
    }
};