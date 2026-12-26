<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'admission_number' => 'ADM' . fake()->unique()->numerify('####'),
            'name' => fake()->name(),
            'class' => fake()->randomElement(Student::CLASSES),
            'section' => fake()->randomElement(Student::SECTIONS),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-6 years'),
            'guardian_name' => fake()->name(),
            'guardian_contact' => fake()->numerify('9#########'),
            'status' => fake()->randomElement(Student::STATUSES),
        ];
    }
}