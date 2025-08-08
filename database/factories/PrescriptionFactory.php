<?php

namespace Database\Factories;

use App\Models\Prescription;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'doctor_id' => Doctor::factory(),
            'prescription_date' => $this->faker->date(),
            'expiry_date' => $this->faker->date(),
            'notes' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}