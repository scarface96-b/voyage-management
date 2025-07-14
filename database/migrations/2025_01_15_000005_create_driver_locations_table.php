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
        Schema::create('driver_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null');
            $table->uuid('voyage_id')->nullable();
            $table->foreign('voyage_id')->references('id')->on('voyages')->onDelete('set null');
            
            // Location data
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('accuracy', 8, 2)->nullable(); // meters
            
            // Driver status
            $table->enum('status', ['available', 'driving', 'loading', 'unloading', 'break', 'offline'])->default('available');
            $table->enum('duty_status', ['on_duty', 'off_duty', 'driving', 'sleeper_berth'])->default('off_duty');
            
            // Timestamps
            $table->timestamp('located_at');
            $table->timestamp('status_changed_at')->nullable();
            
            // Additional data
            $table->string('location_source')->default('mobile'); // mobile, gps_device, manual
            $table->json('metadata')->nullable(); // Battery level, signal strength, etc.
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id', 'located_at']);
            $table->index(['vehicle_id', 'located_at']);
            $table->index(['voyage_id', 'located_at']);
            $table->index('located_at');
            $table->index(['latitude', 'longitude']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_locations');
    }
};
