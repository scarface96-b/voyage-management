<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Voyage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voyage>
 */
class VoyageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_facture' => 'FAC-' . $this->faker->year . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'date_recu' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'tracteur_matricule' => 'TR-' . $this->faker->unique()->numberBetween(100, 999),
            'sr_matricule' => 'SR-' . $this->faker->unique()->numberBetween(100, 999),
            'fournisseur_id' => User::factory(),
            'sous_traitant_id' => null,
            'type_voyage' => $this->faker->randomElement(['aller', 'retour', 'aller-retour']),
            'depart_place_type' => $this->faker->city,
            'arrive_place_type' => $this->faker->city,
            'n_cmr' => 'CMR-' . $this->faker->unique()->numberBetween(10000, 99999),
            'montant_achat' => $this->faker->randomFloat(2, 500, 5000),
            'montant_vente' => $this->faker->randomFloat(2, 600, 6000),
            'echeances' => $this->faker->dateTimeBetween('now', '+60 days'),
            'modalites_paiement' => $this->faker->randomElement(['cash', 'cheque', 'virement']),
            'n_transaction' => $this->faker->optional()->regexify('[A-Z0-9]{10}'),
            'date_paiement' => $this->faker->optional()->dateTimeBetween('-30 days', '+30 days'),
            'status' => Voyage::STATUS_INITIAL,
            'reception_cmr1_valide' => false,
            'reception_cmr2_valide' => false,
        ];
    }

    /**
     * Indicate that the voyage is assigned to a driver.
     */
    public function assigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'sous_traitant_id' => User::factory(),
            'status' => Voyage::STATUS_ATTRIBUE,
        ]);
    }

    /**
     * Indicate that the voyage attribution is validated.
     */
    public function attributionValidated(): static
    {
        return $this->state(fn (array $attributes) => [
            'sous_traitant_id' => User::factory(),
            'status' => Voyage::STATUS_RECU_ATTRIBUTION,
        ]);
    }

    /**
     * Indicate that the voyage decrochage is validated.
     */
    public function decrochageValidated(): static
    {
        return $this->state(fn (array $attributes) => [
            'sous_traitant_id' => User::factory(),
            'status' => Voyage::STATUS_DECROCHAGE,
        ]);
    }

    /**
     * Indicate that the voyage is complete.
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'sous_traitant_id' => User::factory(),
            'status' => Voyage::STATUS_COMPLET,
            'reception_cmr1_valide' => true,
            'reception_cmr2_valide' => true,
            'date_paiement' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    /**
     * Indicate that the voyage is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'echeances' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
        ]);
    }
}
