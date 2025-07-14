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
        Schema::create('vehicle_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null');
            $table->uuid('voyage_id')->nullable();
            $table->foreign('voyage_id')->references('id')->on('voyages')->onDelete('set null');
            
            // GPS coordinates
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('altitude', 8, 2)->nullable();
            $table->decimal('speed', 5, 2)->nullable(); // km/h
            $table->decimal('heading', 5, 2)->nullable(); // degrees 0-360
            $table->decimal('accuracy', 8, 2)->nullable(); // meters
            
            // Vehicle status
            $table->enum('engine_status', ['on', 'off', 'idle'])->default('off');
            $table->decimal('fuel_level', 5, 2)->nullable(); // percentage
            $table->decimal('odometer', 10, 2)->nullable(); // km
            $table->json('sensor_data')->nullable(); // Additional sensor data
            
            // Tracking metadata
            $table->timestamp('tracked_at');
            $table->string('tracking_source')->default('gps'); // gps, manual, estimated
            $table->boolean('is_valid')->default(true);
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['vehicle_id', 'tracked_at']);
            $table->index(['driver_id', 'tracked_at']);
            $table->index(['voyage_id', 'tracked_at']);
            $table->index('tracked_at');
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_tracking');
    }
};
