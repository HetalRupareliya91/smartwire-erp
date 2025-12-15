<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('watts', function (Blueprint $table) {
            $table->id();
            $table->string('wattname');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('isDeleted')->default(false);
            $table->timestamps();

            // Optional Foreign Key
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watts');
    }
};
