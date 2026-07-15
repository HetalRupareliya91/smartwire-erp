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
        Schema::create('quotation_configurations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('switches_6a')->nullable();
            $table->string('switches_16a')->nullable();
            $table->string('switch_2way')->nullable();
            $table->string('switches_heavy')->nullable();
            $table->string('switches_curtain')->nullable();
            $table->string('switch_dimmer_2')->nullable();
            $table->string('socket_6a')->nullable();
            $table->string('socket_16a')->nullable();
            $table->string('fan_reg')->nullable();
            $table->string('door_bell')->nullable();
            $table->string('scene_ctrl')->nullable();
            $table->string('panel_color')->nullable();
            $table->string('frame_color')->nullable();
            $table->string('door_lock')->nullable();
            $table->string('room')->nullable();
            $table->string('location_in_room')->nullable();
            $table->string('custom_icon')->nullable();
            $table->string('technology')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_configurations');
    }
};
