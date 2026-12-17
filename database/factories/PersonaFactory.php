<?php

namespace Database\Factories;

use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\Sexo;

/**
 * @extends Factory<Persona>
 */
class PersonaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->firstName(),
            'apellido' => $this->faker->lastName(),
            'sexo' => $this->faker->randomElement([Sexo::Masculino, Sexo::Femenino]),
            'tipo_documento' => $this->faker->randomElement(['cedula', 'pasaporte', 'otro']),
            'numero_documento' => $this->faker->unique()->numerify('########'),
            'fecha_nacimiento' => $this->faker->date(),
            'correo' => $this->faker->unique()->safeEmail(),
            'telefono' => $this->faker->phoneNumber(),
            'direccion' => $this->faker->address(),
            'ciudade_id' => \App\Models\Ciudade::inRandomOrder()->value('id')
                ?? \App\Models\Ciudade::factory(),
        ];
    }
}
