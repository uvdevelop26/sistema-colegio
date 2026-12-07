<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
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
            'Administrador',
            'Profesor',
            'Estudiante',
            'Padre',
        ]);


        return [
            'nombre' => $nombre,
            'descripcion' => $this->faker->sentence(),
            'estado' => $this->faker->randomElement(['activo', 'inactivo']),
            // Creamos el slug a partir del nombre generado
            'slug' => Str::slug($nombre . '-' . $this->faker->unique()->numberBetween(1, 1000)),
        ];
    }
}
