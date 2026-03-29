<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('regencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('Kabupaten');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('sawah_area')->default(0);
            $table->integer('penyuluh_count')->default(0);
            $table->integer('popt_count')->default(0);
            $table->integer('pbt_count')->default(0);
            $table->integer('fertilizer_amount')->default(0);
            $table->integer('irrigation_count')->default(0);
            $table->longText('geojson_polygon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regencies');
    }
};
