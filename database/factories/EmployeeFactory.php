<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    protected static int $sequence = 1;

    public function definition(): array
    {
        $number = str_pad((string) self::$sequence++, 6, '0', STR_PAD_LEFT);

        return [
            'serial_number' => '0-' . $number,
            'rank'          => $this->faker->randomElement(array_keys(Employee::RANKS)),
            'first_name'    => $this->faker->firstName(),
            'middle_name'   => $this->faker->optional(0.6)->firstName(), // 60% have a middle name
            'last_name'     => $this->faker->lastName(),
            'date_of_birth' => $this->faker->optional(0.8)->dateTimeBetween('-55 years', '-18 years')?->format('Y-m-d'),
            'unit'          => $this->faker->randomElement(Employee::UNITS),
            'status'        => $this->faker->randomElement([
                'Active', 'Active', 'Active', 'Active',
                'AWOL', 'Retired', 'Discharged', 'KIA',
            ]),
        ];
    }
}
