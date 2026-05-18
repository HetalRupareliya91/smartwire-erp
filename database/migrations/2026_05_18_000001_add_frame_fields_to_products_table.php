<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'frame_color')) {
                $table->string('frame_color')->nullable()->after('amp_id');
            }

            if (!Schema::hasColumn('products', 'frame_material')) {
                $table->string('frame_material')->nullable()->after('frame_color');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'frame_material')) {
                $table->dropColumn('frame_material');
            }

            if (Schema::hasColumn('products', 'frame_color')) {
                $table->dropColumn('frame_color');
            }
        });
    }
};
