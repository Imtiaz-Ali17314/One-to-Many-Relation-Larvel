<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    protected $model = \App\Models\Book::class;

    public function definition(): array
    {
        return [
            'book' => $this->faker->sentence(3),
            'date' => $this->faker->date(),
            'student_id' => Student::inRandomOrder()->first()->id,
        ];
    }
}