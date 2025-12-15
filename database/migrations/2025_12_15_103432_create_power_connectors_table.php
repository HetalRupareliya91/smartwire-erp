<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('power_connectors', function (Blueprint $table) {
            $table->id();
            $table->string('power_connector_name');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('isDeleted')->default(false);
            $table->timestamps();

            // Optional best practices
            // $table->unique('power_connector_name');
            // $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('power_connectors');
    }
};
