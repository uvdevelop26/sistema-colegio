<?php

namespace Database\Factories;

use App\Models\Actividade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Actividade>
 */
class ActividadeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fecha' => $this->faker->date(),
            'actividad' => $this->faker->sentence(),
            'institucione_id' => \App\Models\Institucione::inRandomOrder()->value('id')
                ?? \App\Models\Institucione::factory(),
        ];
    }
}
