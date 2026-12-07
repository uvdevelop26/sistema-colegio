<?php

namespace Database\Factories;

use App\Models\Ciudade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ciudade>
 */
class CiudadeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->randomElement([
                'Asunción',
                'Mauricio José Troche'
            ]),

            'paise_id' => \App\Models\Paise::inRandomOrder()->value('id')
                ?? \App\Models\Paise::factory(),
        ];
    }
}
