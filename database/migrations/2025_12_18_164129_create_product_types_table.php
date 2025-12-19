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
        // Drop table if it exists with incorrect schema
        Schema::dropIfExists('product_types');
        
        Schema::create('product_types', function (Blueprint $table) {
            $table->id();
            $table->string('product_type_name');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('isDeleted')->default(false);
            $table->timestamps();

            // Optional FK (recommended)
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_types');
    }
};
