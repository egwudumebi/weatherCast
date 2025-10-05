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
        Schema::create('weather_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weather_location_id')->constrained()->onDelete('cascade');
            $table->decimal('temperature', 5, 2);
            $table->decimal('feels_like', 5, 2);
            $table->integer('humidity');
            $table->integer('pressure');
            $table->decimal('visibility', 8, 2)->nullable();
            $table->decimal('uv_index', 4, 2)->nullable();
            $table->string('condition_main');
            $table->string('condition_description');
            $table->string('condition_icon');
            $table->decimal('wind_speed', 5, 2);
            $table->integer('wind_direction')->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();
            
            $table->index(['weather_location_id', 'recorded_at']);
            $table->index('recorded_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_history');
    }
};
