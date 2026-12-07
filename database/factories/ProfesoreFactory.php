<?php

namespace Database\Factories;

use App\Models\Profesore;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profesore>
 */
class ProfesoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fecha_contratacion' => $this->faker->date(),
            'formacion_academica' => $this->faker->sentence(),
            'especialidad' => $this->faker->sentence(),
            'observacion' => $this->faker->sentence(),
            'persona_id' => \App\Models\Persona::inRandomOrder()->value('id')
                ?? \App\Models\Persona::factory(),
        ];
    }
}
