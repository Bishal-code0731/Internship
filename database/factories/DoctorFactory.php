<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'specialization' => $this->faker->jobTitle,
            'license_number' => 'DR-' . $this->faker->unique()->numberBetween(1000, 9999),
            'phone' => $this->faker->phoneNumber,
            'hospital' => $this->faker->company,
        ];
    }
}