<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function logout(): void
    {
        auth()->logout();
        $this->flushSession();
    }

    private function makeUser(string $role, string $password = 'secret123'): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make($password),
        ]);
    }

    public function test_guest_is_redirected_to_login_everywhere(): void
    {
        $this->logout();

        foreach (['/', '/student', '/course', '/enrollment', '/users', '/student/add'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->get('/login')->assertOk()->assertSee('Login');
    }

    public function test_first_admin_setup_works_once_then_closes(): void
    {
        User::query()->delete(); // remove the admin created by TestCase
        $this->logout();

        $this->get('/login')->assertOk()->assertSee('إنشاء أول حساب Admin');
        $this->get('/setup')->assertOk();

        $this->post('/setup', [
            'name' => 'Owner Admin',
            'email' => 'owner@example.com',
            'password' => 'my-own-pass',
            'password_confirmation' => 'my-own-pass',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'owner@example.com', 'role' => 'admin']);

        // Setup is closed now.
        $this->post('/logout');
        $this->get('/setup')->assertRedirect('/login');
        $this->post('/setup', [
            'name' => 'Second', 'email' => 'second@example.com',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'second@example.com']);
    }

    public function test_login_wrong_and_correct_password_and_logout(): void
    {
        $user = $this->makeUser('teacher');
        $this->logout();

        $this->from('/login')->post('/login', [
            'email' => $user->email, 'password' => 'wrong-pass',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $user->email, 'password' => 'secret123', 'remember' => '1',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->get('/')->assertOk()->assertSee($user->name)->assertSee('Teacher')->assertSee('Logout');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_has_full_crud_and_users_page(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser('admin');
        $this->actingAs($admin);

        $this->get('/users')->assertOk()->assertSee('Add User');
        $this->get('/student/add')->assertOk();
        $this->get('/course/add')->assertOk();
        $this->get('/enrollment/add')->assertOk();

        $this->post('/student/save', [
            'name' => 'Admin Student', 'email' => 'as@example.com', 'phone' => '777000111', 'age' => 20,
        ])->assertRedirect('/student');
        $student = Student::where('email', 'as@example.com')->firstOrFail();

        $this->post('/course/save', [
            'name' => 'Admin Course', 'description' => 'A course created by admin',
            'capacity' => 30, 'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'image' => UploadedFile::fake()->image('c.jpg'),
        ])->assertRedirect('/course');
        $course = Course::where('name', 'Admin Course')->firstOrFail();

        $this->post('/enrollment/save', [
            'student_id' => $student->id, 'course_ids' => [$course->id],
        ])->assertRedirect('/enrollment');
        $enrollment = Enrollment::firstOrFail();

        $this->delete("/enrollment/delete/{$enrollment->id}")->assertRedirect('/enrollment');
        $this->delete("/course/delete/{$course->id}")->assertRedirect('/course');
        $this->delete("/student/delete/{$student->id}")->assertRedirect('/student');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_admin_creates_teacher_and_viewer_with_chosen_credentials(): void
    {
        $this->actingAs($this->makeUser('admin'));

        $this->post('/users/save', [
            'name' => 'My Teacher', 'email' => 'teacher@mine.test',
            'password' => 'teacher-pass', 'password_confirmation' => 'teacher-pass',
            'role' => 'teacher',
        ])->assertRedirect('/users');
        $this->post('/users/save', [
            'name' => 'My Viewer', 'email' => 'viewer@mine.test',
            'password' => 'viewer-pass', 'password_confirmation' => 'viewer-pass',
            'role' => 'viewer',
        ])->assertRedirect('/users');

        $this->assertDatabaseHas('users', ['email' => 'teacher@mine.test', 'role' => 'teacher']);
        $this->assertDatabaseHas('users', ['email' => 'viewer@mine.test', 'role' => 'viewer']);

        // And they can really log in with the chosen passwords.
        $this->post('/logout');
        $this->post('/login', ['email' => 'teacher@mine.test', 'password' => 'teacher-pass'])
            ->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_teacher_permissions_and_ui(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $enrollment = Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
        $this->actingAs($this->makeUser('teacher'));

        // Can view everything
        $this->get('/student')->assertOk()->assertSee('Add Student');
        $this->get('/course')->assertOk()->assertDontSee('Add Course');
        $this->get('/enrollment')->assertOk()->assertSee('Enroll Student');
        $this->get('/')->assertOk()->assertDontSee('👥 Users');

        // Can add/edit students + enrollments
        $this->get('/student/add')->assertOk();
        $this->post('/student/save', [
            'name' => 'Teacher Student', 'email' => 'ts@example.com', 'phone' => '777000222', 'age' => 21,
        ])->assertRedirect('/student');
        $this->get("/student/{$student->id}")->assertOk();
        $this->put("/student/update/{$student->id}", [
            'name' => 'Edited By Teacher', 'email' => $student->email, 'phone' => '777000333', 'age' => 22,
        ])->assertRedirect('/student');
        $this->get('/enrollment/add')->assertOk();
        $this->get("/enrollment/{$enrollment->id}")->assertOk();

        // Cannot: courses management, any delete, users page
        $this->get('/course/add')->assertForbidden();
        $this->post('/course/save', [])->assertForbidden();
        $this->get("/course/{$course->id}")->assertForbidden();
        $this->put("/course/update/{$course->id}", [])->assertForbidden();
        $this->delete("/course/delete/{$course->id}")->assertForbidden();
        $this->delete("/student/delete/{$student->id}")->assertForbidden();
        $this->delete("/enrollment/delete/{$enrollment->id}")->assertForbidden();
        $this->get('/users')->assertForbidden();
        $this->post('/users/save', [])->assertForbidden();

        $this->assertDatabaseHas('students', ['id' => $student->id]);
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_viewer_is_view_only_and_ui_hides_actions(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $enrollment = Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
        $this->actingAs($this->makeUser('viewer'));

        // Lists + search work, action buttons are hidden
        $this->get('/student')->assertOk()->assertDontSee('Add Student');
        $this->get('/student?search='.$student->name)->assertOk();
        $this->get('/course')->assertOk()->assertDontSee('Add Course');
        $this->get('/enrollment')->assertOk()->assertDontSee('Enroll Student');
        $this->get('/')->assertOk()->assertSee('Viewer')->assertDontSee('👥 Users');

        // Every write is forbidden server-side
        $this->get('/student/add')->assertForbidden();
        $this->post('/student/save', [
            'name' => 'Nope', 'email' => 'nope@example.com', 'phone' => '1', 'age' => 20,
        ])->assertForbidden();
        $this->get("/student/{$student->id}")->assertForbidden();
        $this->put("/student/update/{$student->id}", [])->assertForbidden();
        $this->delete("/student/delete/{$student->id}")->assertForbidden();
        $this->get('/course/add')->assertForbidden();
        $this->post('/course/save', [])->assertForbidden();
        $this->delete("/course/delete/{$course->id}")->assertForbidden();
        $this->get('/enrollment/add')->assertForbidden();
        $this->post('/enrollment/save', [])->assertForbidden();
        $this->get("/enrollment/{$enrollment->id}")->assertForbidden();
        $this->delete("/enrollment/delete/{$enrollment->id}")->assertForbidden();
        $this->get('/users')->assertForbidden();

        $this->assertDatabaseMissing('students', ['email' => 'nope@example.com']);
        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }

    public function test_admin_cannot_delete_self_or_last_admin(): void
    {
        $admin = $this->makeUser('admin');
        User::where('id', '!=', $admin->id)->delete();
        $this->actingAs($admin);

        $this->from('/users')->delete("/users/delete/{$admin->id}")
            ->assertRedirect('/users')->assertSessionHasErrors('user');
        $this->from("/users/{$admin->id}/edit")->put("/users/update/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'viewer',
        ])->assertSessionHasErrors('role');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }
}
