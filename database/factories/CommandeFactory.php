<?php

namespace Database\Factories;

use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Commande>
 */
class CommandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_client' => fake()->numberBetween(1, 10),
            'id_produit' => fake()->numberBetween(1, 20),
            'quantite' => fake()->numberBetween(1, 10),
            'date' => fake()->date(),
        ];
    }
}
