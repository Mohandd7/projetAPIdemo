<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->lastname(),
            'prenom' => fake()->firstName(),
            'email' => fake()->unique()->email(),
            'password' => Hash::make('secret'),
        ];
    }
}
