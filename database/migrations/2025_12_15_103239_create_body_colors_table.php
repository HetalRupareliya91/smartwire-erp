<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('body_colors', function (Blueprint $table) {
            $table->id();
            $table->string('color_name');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('isDeleted')->default(false);
            $table->timestamps();

            // Optional: unique + foreign key
            // $table->unique('color_name');
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('body_colors');
    }
};
