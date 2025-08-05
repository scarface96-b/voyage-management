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
            // Drop the existing foreign key constraint
            $table->dropForeign(['fournisseur_id']);
            
            // Add the new foreign key constraint pointing to clients table
            $table->foreign('fournisseur_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            // Drop the clients foreign key constraint
            $table->dropForeign(['fournisseur_id']);
            
            // Restore the original foreign key constraint pointing to users table
            $table->foreign('fournisseur_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
