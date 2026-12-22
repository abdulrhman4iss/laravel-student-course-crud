<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullLoopCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_all_list_and_add_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('Enrollments');
        $this->get('/student')->assertOk();
        $this->get('/student/add')->assertOk();
        $this->get('/course')->assertOk();
        $this->get('/course/add')->assertOk();
        $this->get('/enrollment')->assertOk()->assertSee('Course Enrollments');
        $this->get('/enrollment/add')->assertOk()->assertSee('name="status"', false);
        $this->assertFileExists(public_path('css/app.css'));
    }

    public function test_student_full_crud_and_search(): void
    {
        $this->post('/student/save', [
            'name' => 'Issa Test',
            'email' => 'issa.test@example.com',
            'phone' => '0500000000',
            'age' => 22,
        ])->assertRedirect('/student');

        $student = Student::where('email', 'issa.test@example.com')->firstOrFail();

        $this->get('/student?search=Issa')->assertOk()->assertSee('Issa Test');
        $this->get("/student/{$student->id}")->assertOk()->assertSee('Issa Test');

        $this->put("/student/update/{$student->id}", [
            'name' => 'Issa Updated',
            'email' => 'issa.test@example.com',
            'phone' => '0511111111',
            'age' => 23,
        ])->assertRedirect('/student');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Issa Updated',
            'age' => 23,
        ]);

        // Duplicate email is a validation error, not a 500.
        $this->from('/student/add')->post('/student/save', [
            'name' => 'Copy',
            'email' => 'issa.test@example.com',
            'phone' => '0522222222',
            'age' => 20,
        ])->assertSessionHasErrors('email');

        $this->delete("/student/delete/{$student->id}")->assertRedirect('/student');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_full_crud_and_search(): void
    {
        Storage::fake('public');

        $this->post('/course/save', [
            'name' => 'Laravel Basics',
            'image' => UploadedFile::fake()->image('course.jpg'),
            'description' => 'A complete Laravel basics course for students.',
            'capacity' => 30,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addMonth()->format('Y-m-d'),
        ])->assertRedirect('/course');

        $course = Course::where('name', 'Laravel Basics')->firstOrFail();

        $this->get('/course?search=Laravel')->assertOk()->assertSee('Laravel Basics');
        $this->get("/course/{$course->id}")->assertOk()->assertSee('Laravel Basics');

        // Update without choosing a new image keeps the old one.
        $this->put("/course/update/{$course->id}", [
            'name' => 'Laravel Advanced',
            'description' => 'A complete Laravel advanced course for students.',
            'capacity' => 40,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addMonths(2)->format('Y-m-d'),
        ])->assertRedirect('/course');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Advanced',
            'capacity' => 40,
        ]);
        $this->assertNotEmpty($course->fresh()->image);

        $this->delete("/course/delete/{$course->id}")->assertRedirect('/course');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_enrollment_status_only_update_and_search(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create(['capacity' => 10]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        $this->get("/enrollment/{$enrollment->id}")->assertOk()->assertSee('Edit Enrollment');

        // Exactly what the user does: open Update, change only Active -> Inactive, save.
        $this->put("/enrollment/update/{$enrollment->id}", [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'inactive',
        ])->assertRedirect('/enrollment')->assertSessionHasNoErrors();

        $this->assertSame('inactive', $enrollment->fresh()->status);
        $this->get('/enrollment?search=inactive')->assertOk()->assertSee('Inactive');
        $this->get('/enrollment?search='.$student->name)->assertOk()->assertSee($student->name);
    }

    public function test_enrollment_update_without_status_field_keeps_existing_status(): void
    {
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $course = Course::factory()->create(['capacity' => 10]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'pending',
        ]);

        // An edit page opened/cached before the status field existed sends no status.
        $this->put("/enrollment/update/{$enrollment->id}", [
            'student_id' => $otherStudent->id,
            'course_id' => $course->id,
        ])->assertRedirect('/enrollment')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $otherStudent->id,
            'status' => 'pending',
        ]);
    }

    public function test_enrollment_update_does_not_crash_before_status_migration_runs(): void
    {
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $course = Course::factory()->create(['capacity' => 10]);
        $otherCourse = Course::factory()->create(['capacity' => 10]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        // The user's laptop after `git pull` but before `php artisan migrate`:
        // the code knows about status, the database column does not exist yet.
        Schema::table('enrollments', function ($table) {
            $table->dropColumn('status');
        });

        $this->get('/enrollment')->assertOk();
        $this->get('/enrollment?search=active')->assertOk();
        $this->get("/enrollment/{$enrollment->id}")->assertOk();

        $this->put("/enrollment/update/{$enrollment->id}", [
            'student_id' => $otherStudent->id,
            'course_id' => $otherCourse->id,
            'status' => 'inactive',
        ])->assertRedirect('/enrollment')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $otherStudent->id,
            'course_id' => $otherCourse->id,
        ]);

        // Adding an enrollment must not crash either in that state.
        $thirdCourse = Course::factory()->create(['capacity' => 10]);
        $this->post('/enrollment/save', [
            'student_id' => $otherStudent->id,
            'course_ids' => [$thirdCourse->id],
            'status' => 'active',
        ])->assertRedirect('/enrollment')->assertSessionHasNoErrors();
    }
}
