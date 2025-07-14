<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            // Add columns with existence checks and proper ordering
            $this->addColumnSafe($table, 'sr_matricule', 'string', ['nullable'], 'tracteur_matricule');
            $this->addColumnSafe($table, 'fournisseur_id', 'foreignId', ['nullable', 'constrained' => 'users'], 'sr_matricule');
            $this->addColumnSafe($table, 'sous_traitant_id', 'foreignId', ['nullable', 'constrained' => 'users'], 'fournisseur_id');
            
            $this->addColumnSafe($table, 'type_voyage', 'enum', [
                'allowed' => ['aller', 'retour', 'aller-retour'],
                'default' => 'aller'
            ], 'sous_traitant_id');
            
            // Sequentially add remaining columns
            $previous = 'type_voyage';
            $columns = [
                'depart_place_type' => ['type' => 'string', 'nullable' => true],
                'arrive_place_type' => ['type' => 'string', 'nullable' => true],
                'n_cmr' => ['type' => 'string', 'nullable' => true],
                'montant_achat' => ['type' => 'decimal', 'args' => [15, 2], 'nullable' => true],
                'montant_vente' => ['type' => 'decimal', 'args' => [15, 2], 'nullable' => true],
                'echeances' => ['type' => 'dateTime', 'nullable' => true],
                'modalities_paiement' => ['type' => 'string', 'nullable' => true],
                'n_transaction' => ['type' => 'string', 'nullable' => true],
                'date_paiement' => ['type' => 'dateTime', 'nullable' => true],
                'status' => [
                    'type' => 'enum',
                    'allowed' => ['initial', 'attribue', 'recu_attribution', 'decrochage', 'reception_cmr', 'complet'],
                    'default' => 'initial'
                ],
                'reception_cmr1_valide' => ['type' => 'boolean', 'default' => false],
                'reception_cmr2_valide' => ['type' => 'boolean', 'default' => false],
            ];
            
            foreach ($columns as $name => $def) {
                $this->addColumnSafe($table, $name, $def['type'], $def, $previous);
                $previous = $name;
            }
        });
    }

    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            // Drop foreign keys first
            $this->dropForeignIfExists($table, 'voyages_fournisseur_id_foreign');
            $this->dropForeignIfExists($table, 'voyages_sous_traitant_id_foreign');
            
            // Drop columns in reverse order
            $columns = array_reverse([
                'sr_matricule', 'fournisseur_id', 'sous_traitant_id',
                'type_voyage', 'depart_place_type', 'arrive_place_type',
                'n_cmr', 'montant_achat', 'montant_vente', 'echeances',
                'modalities_paiement', 'n_transaction', 'date_paiement',
                'status', 'reception_cmr1_valide', 'reception_cmr2_valide'
            ]);
            
            foreach ($columns as $column) {
                $this->dropColumnIfExists($table, $column);
            }
        });
    }
    
    // Private helper methods (called within migration class context)
    private function addColumnSafe(Blueprint $table, string $name, string $type, array $options = [], ?string $after = null): void
    {
        if (!Schema::hasColumn('voyages', $name)) {
            $column = $table->{$type}($name, ...($options['args'] ?? []));
            
            if ($type === 'enum' && isset($options['allowed'])) {
                $column->values($options['allowed']);
            }
            
            if (isset($options['default'])) {
                $column->default($options['default']);
            }
            
            if (isset($options['nullable'])) {
                $column->nullable();
            }
            
            if (isset($options['constrained'])) {
                $column->constrained($options['constrained']);
            }
            
            if ($after) {
                $column->after($after);
            }
        }
    }
    
    private function dropColumnIfExists(Blueprint $table, string $column): void
    {
        if (Schema::hasColumn('voyages', $column)) {
            $table->dropColumn($column);
        }
    }
    
    private function dropForeignIfExists(Blueprint $table, string $key): void
    {
        try {
            $table->dropForeign($key);
        } catch (\Exception $e) {
            // Foreign key doesn't exist or already dropped
        }
    }
};