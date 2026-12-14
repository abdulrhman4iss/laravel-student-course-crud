<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $students = Student::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->get();
        return view("student", compact("students", "search"));
    }

    public function create()
    {
        return view('createStudent');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'age' => 'required|integer|between:5,100',
        ]);
        Student::create($data);
        return redirect()->route("student");
    }

    public function edit(Student $student)
    {
        return view('editStudent', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'phone' => 'required|string|max:20',
            'age' => 'required|integer|between:5,100',
        ]);
        $student->update($data);
        return redirect()->route("student");
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route("student");
    }
}
