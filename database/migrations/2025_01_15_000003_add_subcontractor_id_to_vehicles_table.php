<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'subcontractor_id')) {
                $table->foreignId('subcontractor_id')->nullable()->after('status')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('vehicles', 'gps_enabled')) {
                $table->boolean('gps_enabled')->default(false)->after('subcontractor_id');
            }
            if (!Schema::hasColumn('vehicles', 'gps_device_id')) {
                $table->string('gps_device_id')->nullable()->after('gps_enabled');
            }
            if (!Schema::hasColumn('vehicles', 'last_location_update')) {
                $table->timestamp('last_location_update')->nullable()->after('gps_device_id');
            }
        });
        
        // Add indexes separately to avoid conflicts
        try {
            DB::statement('CREATE INDEX vehicles_subcontractor_id_status_index ON vehicles (subcontractor_id, status)');
        } catch (\Exception $e) {
            // Index might already exist, ignore
        }
        
        try {
            DB::statement('CREATE INDEX vehicles_gps_enabled_index ON vehicles (gps_enabled)');
        } catch (\Exception $e) {
            // Index might already exist, ignore
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['subcontractor_id']);
            $table->dropColumn([
                'subcontractor_id',
                'gps_enabled',
                'gps_device_id',
                'last_location_update'
            ]);
        });
    }
};
