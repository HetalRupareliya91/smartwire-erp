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
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
 
            // order | quotation | delivery
            $table->string('template_type', 50);
 
            // Title shown in settings
            $table->string('title');
 
            // Message content with placeholders like [name]
            $table->text('message_body');
 
            // Status
            $table->boolean('is_active')->default(true);
 
            // Created by admin/sub-admin
            $table->unsignedBigInteger('created_by')->nullable();
 
            // Soft delete flag
            $table->boolean('is_deleted')->default(false);
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_templates');
    }
};
