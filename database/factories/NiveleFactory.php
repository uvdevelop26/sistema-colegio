<?php

namespace Database\Factories;

use App\Models\Nivele;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Nivele>
 */
class NiveleFactory extends Factory
{

    public function definition(): array
    {
        $nombre = $this->faker->randomElement([
            'Primer Ciclo',
            'Segundo Ciclo',
            'Tercer Ciclo',
            'Bachillerato',
        ]);

        return [
            'nombre' => $nombre,
            'descripcion' => $this->faker->sentence(),
            'slug' => Str::slug($nombre) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'institucione_id' => \App\Models\Institucione::inRandomOrder()->value('id')
                ?? \App\Models\Institucione::factory(),
        ];
    }
}
