<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plate_number' => strtoupper($this->faker->bothify('?? #### ??')),
            'brand' => $this->faker->randomElement(['Mitsubishi', 'Hino', 'Isuzu']),
            'model' => $this->faker->randomElement(['L300', 'Dutro', 'Elf']),
            'year' => $this->faker->numberBetween(2005, 2025),
            'capacity_m3' => $this->faker->randomFloat(2, 1, 20),
        ];
    }
}
