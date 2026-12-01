<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'lien_image' => 'https://picsum.photos/seed/'.fake()->numerify().'/150/200',
            'prix' => fake()->randomFloat(2, 1, 1000),
            'tva' => fake()->randomElement([5.5, 10, 20]),
        ];
    }
}
