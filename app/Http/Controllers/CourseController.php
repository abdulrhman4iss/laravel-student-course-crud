<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $courses = Course::query()->withCount('enrollments')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->get();
        return view("course", compact("courses", "search"));
    }

    public function create()
    {
        return view('createCourse');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:courses,name',
            'image' => 'required|image|mimes:png,jpg,jpeg',
            'description' => 'required|string|min:10',
            'capacity' => 'required|integer|between:10,100',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store("course", "public");
        }
        Course::create($data);
        return redirect()->route("course");
    }

    public function edit(Course $course)
    {
        return view('editCourse', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('courses', 'name')->ignore($course->id)],
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
            'description' => 'required|string|min:10',
            'capacity' => 'required|integer|between:10,100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);
        if ($data['capacity'] < $course->enrollments()->count()) {
            throw ValidationException::withMessages([
                'capacity' => 'Capacity cannot be less than the number of enrolled students.',
            ]);
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store("course", "public");
        } else {
            unset($data['image']);
        }
        $course->update($data);
        return redirect()->route("course");
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route("course");
    }
}
