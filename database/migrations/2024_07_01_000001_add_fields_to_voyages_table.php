<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('voyages', function (Blueprint $table) {
            if (!Schema::hasColumn('voyages', 'intermediate_stops')) {
                $table->text('intermediate_stops')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'cargo_description')) {
                $table->text('cargo_description')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'weight')) {
                $table->float('weight')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'volume_unit')) {
                $table->string('volume_unit')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'special_refrigerated')) {
                $table->boolean('special_refrigerated')->default(false);
            }
            if (!Schema::hasColumn('voyages', 'special_dangerous')) {
                $table->boolean('special_dangerous')->default(false);
            }
            if (!Schema::hasColumn('voyages', 'special_fragile')) {
                $table->boolean('special_fragile')->default(false);
            }
            if (!Schema::hasColumn('voyages', 'driver_id')) {
                $table->unsignedBigInteger('driver_id')->nullable();
                $table->foreign('driver_id')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('voyages', 'vehicle_id')) {
                $table->unsignedBigInteger('vehicle_id')->nullable();
                // Ensure vehicles table exists and id column type matches
                $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('voyages', function (Blueprint $table) {
            if (Schema::hasColumn('voyages', 'driver_id')) {
                $table->dropForeign(['driver_id']);
            }
            if (Schema::hasColumn('voyages', 'vehicle_id')) {
                $table->dropForeign(['vehicle_id']);
            }
            $columns = [
                'intermediate_stops',
                'cargo_description',
                'weight',
                'volume_unit',
                'special_refrigerated',
                'special_dangerous',
                'special_fragile',
                'driver_id',
                'vehicle_id',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('voyages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
