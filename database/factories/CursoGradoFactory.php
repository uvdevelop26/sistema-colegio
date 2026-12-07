<?php

namespace Database\Factories;

use App\Models\CursoGrado;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CursoGrado>
 */
class CursoGradoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //nombre base
        $nombre = $this->faker->unique()->randomElement([
            'Primer Grado',
            'Segundo Grado',
            'Tercer Grado',
            'Cuarto Grado',
        ]);

        return [
            'nombre' => $nombre,
            'turno' => $this->faker->randomElement([
                'Mañana',
                'Tarde',
                'Noche',
                'Mixto'
            ]),
            'descripcion' => $this->faker->sentence(),
            'slug' => Str::slug($nombre . '-' . $this->faker->unique()->numberBetween(1, 1000)),
            'nivele_id' => \App\Models\Nivele::inRandomOrder()->value('id')
                ?? \App\Models\Nivele::factory(),
            'profesore_id' => \App\Models\Profesore::inRandomOrder()->value('id')
                ?? \App\Models\Profesore::factory(),
        ];
    }
}
