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
        Schema::table('vehicles', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('vehicles', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('vehicles', 'license_plate')) {
                $table->string('license_plate')->nullable()->after('registration_number');
            }
            if (!Schema::hasColumn('vehicles', 'type')) {
                $table->string('type')->after('license_plate');
            }
            if (!Schema::hasColumn('vehicles', 'capacity')) {
                $table->decimal('capacity', 10, 2)->nullable()->after('year');
            }
            if (!Schema::hasColumn('vehicles', 'status')) {
                $table->enum('status', ['available', 'in_use', 'maintenance', 'out_of_service'])->default('available')->after('capacity');
            }
            if (!Schema::hasColumn('vehicles', 'fuel_type')) {
                $table->enum('fuel_type', ['diesel', 'gasoline', 'electric', 'hybrid'])->nullable()->after('status');
            }
            if (!Schema::hasColumn('vehicles', 'mileage')) {
                $table->integer('mileage')->nullable()->after('fuel_type');
            }
            if (!Schema::hasColumn('vehicles', 'last_maintenance')) {
                $table->date('last_maintenance')->nullable()->after('mileage');
            }
            if (!Schema::hasColumn('vehicles', 'next_maintenance')) {
                $table->date('next_maintenance')->nullable()->after('last_maintenance');
            }
            if (!Schema::hasColumn('vehicles', 'insurance_expiry')) {
                $table->date('insurance_expiry')->nullable()->after('next_maintenance');
            }
            if (!Schema::hasColumn('vehicles', 'notes')) {
                $table->text('notes')->nullable()->after('insurance_expiry');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $columnsToCheck = [
                'name', 'license_plate', 'type', 'capacity', 'status',
                'fuel_type', 'mileage', 'last_maintenance', 'next_maintenance',
                'insurance_expiry', 'notes'
            ];
            
            foreach ($columnsToCheck as $column) {
                if (Schema::hasColumn('vehicles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
