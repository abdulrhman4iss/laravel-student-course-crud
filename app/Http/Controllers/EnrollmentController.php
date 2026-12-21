<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $enrollments = Enrollment::query()
            ->with(['student', 'course' => fn ($query) => $query->withCount('enrollments')])
            ->when($search, function ($query, $search) {
                $query->whereHas('student', function ($studentQuery) use ($search) {
                    $studentQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('course', function ($courseQuery) use ($search) {
                    $courseQuery->where('name', 'like', "%{$search}%");
                })->orWhere('status', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('enrollment', compact('enrollments', 'search'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::withCount('enrollments')->orderBy('name')->get();

        return view('createEnrollment', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'required|integer|distinct|exists:courses,id',
            'status' => ['required', Rule::in(Enrollment::STATUSES)],
        ]);

        DB::transaction(function () use ($data) {
            $courses = Course::query()
                ->whereIn('id', $data['course_ids'])
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $alreadyEnrolled = Enrollment::query()
                ->where('student_id', $data['student_id'])
                ->whereIn('course_id', $data['course_ids'])
                ->pluck('course_id');

            if ($alreadyEnrolled->isNotEmpty()) {
                $names = $courses->only($alreadyEnrolled->all())->pluck('name')->implode(', ');

                throw ValidationException::withMessages([
                    'course_ids' => "This student is already enrolled in: {$names}.",
                ]);
            }

            $fullCourses = $courses->filter(
                fn (Course $course) => $course->enrollments()->count() >= $course->capacity
            );

            if ($fullCourses->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'course_ids' => 'These courses are full: '.$fullCourses->pluck('name')->implode(', ').'.',
                ]);
            }

            foreach ($data['course_ids'] as $courseId) {
                Enrollment::create([
                    'student_id' => $data['student_id'],
                    'course_id' => $courseId,
                    'status' => $data['status'],
                ]);
            }
        });

        return redirect()->route('enrollment')
            ->with('success', 'Student enrolled in the selected courses successfully.');
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::withCount('enrollments')->orderBy('name')->get();

        return view('editEnrollment', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'status' => ['required', Rule::in(Enrollment::STATUSES)],
        ]);

        DB::transaction(function () use ($data, $enrollment) {
            $course = Course::query()
                ->whereKey($data['course_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $duplicate = Enrollment::query()
                ->where('student_id', $data['student_id'])
                ->where('course_id', $data['course_id'])
                ->whereKeyNot($enrollment->id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'course_id' => 'This student is already enrolled in this course.',
                ]);
            }

            // Changing only the student keeps the same seat in the same course.
            $isSameSeat = (int) $enrollment->course_id === (int) $data['course_id'];

            if (! $isSameSeat && $course->enrollments()->count() >= $course->capacity) {
                throw ValidationException::withMessages([
                    'course_id' => 'This course is full and has no available seats.',
                ]);
            }

            $enrollment->update($data);
        });

        return redirect()->route('enrollment')
            ->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollment')
            ->with('success', 'Enrollment deleted and the seat is available again.');
    }
}
