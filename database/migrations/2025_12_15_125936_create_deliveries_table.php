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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to orders table
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            
            // Foreign key to order_items table (nullable for delivery headers)
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->foreign('order_item_id')->references('id')->on('order_items')->onDelete('cascade');
            
            // Product information (in case order item is deleted)
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            
            // Delivery quantity
            $table->decimal('delivered_quantity', 10, 2)->default(0);
            
            // Original ordered quantity
            $table->decimal('ordered_quantity', 10, 2)->default(0);
            
            // Status of delivery
            $table->enum('status', ['pending', 'delivered', 'partially_delivered', 'cancelled'])->default('pending');
            
            // Delivery person information
            $table->string('delivered_by')->nullable();
            
            // Delivery timestamp
            $table->timestamp('delivered_at')->nullable();
            
            // Notes or comments about the delivery
            $table->text('notes')->nullable();
            
            // Soft deletes and timestamps
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
