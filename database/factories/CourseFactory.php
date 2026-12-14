<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate=fake()->dateTimeBetween('+1 day','+3 months');
        return [
            'name'=>fake()->unique()->words(2, true),
            'image'=>fake()->imageUrl(),
            'description'=>fake()->paragraph(2),
            'capacity'=>fake()->numberBetween(10,100),
            'start_date'=>$startDate->format('Y-m-d'),
            'end_date'=>fake()->dateTimeBetween($startDate,'+1 year')->format('Y-m-d'),
        ];
    }
}
