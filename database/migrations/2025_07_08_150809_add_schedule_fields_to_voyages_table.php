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
        Schema::table('voyages', function (Blueprint $table) {
            if (!Schema::hasColumn('voyages', 'date_depart')) {
                $table->date('date_depart')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'heure_depart')) {
                $table->time('heure_depart')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'date_retour')) {
                $table->date('date_retour')->nullable();
            }
            if (!Schema::hasColumn('voyages', 'heure_retour')) {
                $table->time('heure_retour')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            $columns = ['date_depart', 'heure_depart', 'date_retour', 'heure_retour'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('voyages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
