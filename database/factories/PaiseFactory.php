<?php

namespace Database\Factories;

use App\Models\Paise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Paise>
 */
class PaiseFactory extends Factory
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
                'Paraguay',
                'Argentina',
            ])
        ];
    }
}
