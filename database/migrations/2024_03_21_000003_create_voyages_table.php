<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('id_facture')->unique()->index();
            $table->datetime('date_recu')->index();
            $table->string('tracteur_matricule')->index();
            $table->string('sr_matricule');
            $table->foreignId('fournisseur_id')->constrained('users');
            $table->foreignId('sous_traitant_id')->nullable()->constrained('users');
            $table->enum('type_voyage', ['aller', 'retour', 'aller-retour'])->index();
            $table->string('depart_place_type');
            $table->string('arrive_place_type');
            $table->string('n_cmr')->unique()->index();
            $table->decimal('montant_achat', 10, 2);
            $table->decimal('montant_vente', 10, 2);
            $table->datetime('echeances')->index();
            $table->enum('modalites_paiement', ['cash', 'cheque', 'virement'])->index();
            $table->string('n_transaction')->nullable();
            $table->datetime('date_paiement')->nullable()->index();
            $table->enum('status', [
                'initial',
                'attribue',
                'recu_attribution',
                'decrochage',
                'reception_cmr',
                'complet'
            ])->default('initial')->index();
            $table->boolean('reception_cmr1_valide')->default(false);
            $table->boolean('reception_cmr2_valide')->default(false);
            $table->timestamps();

            // Add composite indexes for common queries
            $table->index(['status', 'date_recu']);
            $table->index(['sous_traitant_id', 'status']);
            $table->index(['fournisseur_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};
