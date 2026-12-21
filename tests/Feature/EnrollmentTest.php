<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrollment_page_loads(): void
    {
        $this->get('/enrollment')->assertOk()->assertSee('Course Enrollments');
        $this->get('/enrollment/add')->assertOk()->assertSee('Choose one or more courses');
    }

    public function test_student_can_enroll_in_multiple_courses(): void
    {
        $student = Student::factory()->create();
        $courses = Course::factory()->count(3)->create(['capacity' => 10]);

        $this->post('/enrollment/save', [
            'student_id' => $student->id,
            'course_ids' => $courses->pluck('id')->all(),
            'status' => 'pending',
        ])->assertRedirect('/enrollment');

        $this->assertDatabaseCount('enrollments', 3);
        $this->assertSame(3, Enrollment::where('status', 'pending')->count());
        $this->assertSame(3, $student->fresh()->courses()->count());
    }

    public function test_full_course_rejects_the_whole_multi_course_enrollment(): void
    {
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $available = Course::factory()->create(['capacity' => 10]);
        $full = Course::factory()->create(['capacity' => 10]);
        Enrollment::create(['student_id' => $otherStudent->id, 'course_id' => $full->id]);
        $full->update(['capacity' => 1]);

        $this->from('/enrollment/add')->post('/enrollment/save', [
            'student_id' => $student->id,
            'course_ids' => [$available->id, $full->id],
            'status' => 'active',
        ])->assertRedirect('/enrollment/add')->assertSessionHasErrors('course_ids');

        $this->assertDatabaseMissing('enrollments', [
            'student_id' => $student->id,
            'course_id' => $available->id,
        ]);
    }

    public function test_duplicate_enrollment_is_rejected(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create(['capacity' => 10]);
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);

        $this->from('/enrollment/add')->post('/enrollment/save', [
            'student_id' => $student->id,
            'course_ids' => [$course->id],
            'status' => 'active',
        ])->assertSessionHasErrors('course_ids');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_enrollment_can_be_edited_and_deleted(): void
    {
        $student = Student::factory()->create();
        $firstCourse = Course::factory()->create(['capacity' => 10]);
        $secondCourse = Course::factory()->create(['capacity' => 10]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $firstCourse->id,
        ]);

        $this->get("/enrollment/{$enrollment->id}")
            ->assertOk()
            ->assertSee('Edit Enrollment');

        $this->put("/enrollment/update/{$enrollment->id}", [
            'student_id' => $student->id,
            'course_id' => $secondCourse->id,
            'status' => 'completed',
        ])->assertRedirect('/enrollment');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'course_id' => $secondCourse->id,
            'status' => 'completed',
        ]);

        $this->delete("/enrollment/delete/{$enrollment->id}")
            ->assertRedirect('/enrollment');

        $this->assertDatabaseMissing('enrollments', ['id' => $enrollment->id]);
        $this->assertSame(10, $secondCourse->fresh()->seatsLeft());
    }

    public function test_editing_into_a_full_course_is_rejected(): void
    {
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $currentCourse = Course::factory()->create(['capacity' => 10]);
        $fullCourse = Course::factory()->create(['capacity' => 10]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $currentCourse->id,
        ]);
        Enrollment::create([
            'student_id' => $otherStudent->id,
            'course_id' => $fullCourse->id,
        ]);
        $fullCourse->update(['capacity' => 1]);

        $this->from("/enrollment/{$enrollment->id}")
            ->put("/enrollment/update/{$enrollment->id}", [
                'student_id' => $student->id,
                'course_id' => $fullCourse->id,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('course_id');

        $this->assertSame($currentCourse->id, $enrollment->fresh()->course_id);
    }

    public function test_course_capacity_cannot_be_reduced_below_enrolled_students(): void
    {
        $course = Course::factory()->create(['capacity' => 10]);
        Student::factory()->count(11)->create()->each(
            fn (Student $student) => Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ])
        );

        $this->from("/course/{$course->id}")->put("/course/update/{$course->id}", [
            'name' => $course->name,
            'description' => $course->description,
            'capacity' => 10,
            'start_date' => $course->start_date,
            'end_date' => $course->end_date,
        ])->assertSessionHasErrors('capacity');

        $this->assertSame(10, $course->fresh()->capacity);
    }

    public function test_status_badge_shows_on_list_and_invalid_status_is_rejected(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create(['capacity' => 10]);
        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        $this->get('/enrollment')->assertOk()
            ->assertSee('Status')
            ->assertSee('badge-active', false)
            ->assertSee('Active');
        $this->get('/enrollment/add')->assertOk()->assertSee('name="status"', false);

        $otherCourse = Course::factory()->create(['capacity' => 10]);
        $this->from('/enrollment/add')->post('/enrollment/save', [
            'student_id' => $student->id,
            'course_ids' => [$otherCourse->id],
            'status' => 'unknown',
        ])->assertSessionHasErrors('status');
        $this->assertDatabaseCount('enrollments', 1);
    }
}
