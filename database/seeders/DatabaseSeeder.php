<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $courses = Course::factory(20)->create();
        $students = Student::factory(20)->create();

        // Each student enrolls in two courses; each course receives two students.
        foreach ($students as $index => $student) {
            foreach ([$index, ($index + 1) % $courses->count()] as $courseIndex) {
                Enrollment::create([
                    'student_id' => $student->id,
                    'course_id' => $courses[$courseIndex]->id,
                    'status' => Enrollment::STATUSES[($index + $courseIndex) % count(Enrollment::STATUSES)],
                ]);
            }
        }
    }
}
