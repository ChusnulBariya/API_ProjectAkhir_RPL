<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    public function definition(): array
    {
        // panjang nomor 9–15 digit
        $length = $this->faker->numberBetween(10, 15);

        // mulai dengan 08 biar mirip nomor HP Indo, sisanya random angka
        $number = '08' . $this->faker->numerify(str_repeat('#', $length - 2));
        return [
            'name' => $this->faker->name(),
            'phone' => $number,
            'address' => $this->faker->address(),
            'date_of_birth' => $this->faker->date(),
        ];
    }
}
