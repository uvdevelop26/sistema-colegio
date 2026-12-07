<?php

namespace Database\Factories;

use App\Models\Institucione;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Institucione>
 */
class InstitucioneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = $this->faker->company();

        return [
            'nombre' => $nombre,
            'telefono' => $this->faker->phoneNumber(),
            'correo' => $this->faker->unique()->safeEmail(),
            'encargado' => $this->faker->name(),
            'direccion' => $this->faker->address(),
            'slug' => Str::slug($nombre . '-' . $this->faker->unique()->numberBetween(1, 1000)),
            'ciudade_id' => \App\Models\Ciudade::inRandomOrder()->value('id')
                ?? \App\Models\Ciudade::factory(),
        ];
    }
}
