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
        Schema::table('users', function (Blueprint $table) {
            // Basic driver information
            $table->string('phone')->nullable();
            $table->enum('status', ['available', 'busy', 'on_leave', 'inactive'])->default('available');
            
            // License information
            $table->string('license_number')->nullable()->unique();
            $table->string('license_type')->nullable();
            $table->date('license_issued')->nullable();
            $table->date('license_expiry')->nullable();
            
            // Personal information
            $table->date('date_of_birth')->nullable();
            $table->string('nationality', 10)->nullable();
            
            // Address information
            $table->string('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            
            // Employment information
            $table->date('hire_date')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'freelance', 'temporary'])->nullable();
            $table->integer('experience_years')->nullable();
            $table->decimal('hourly_rate', 8, 2)->nullable();
            
            // Emergency contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relationship', 50)->nullable();
            
            // Additional fields
            $table->text('notes')->nullable();
            $table->json('certifications')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'status',
                'license_number',
                'license_type',
                'license_issued',
                'license_expiry',
                'date_of_birth',
                'nationality',
                'address',
                'city',
                'postal_code',
                'hire_date',
                'employment_type',
                'experience_years',
                'hourly_rate',
                'emergency_contact_name',
                'emergency_contact_phone',
                'emergency_contact_relationship',
                'notes',
                'certifications',
                'rating',
            ]);
        });
    }
};
