@extends('app')
@section('title', 'Edit Student')
@section('content')
<h2>Edit Student</h2>
<form class="form-card" action="{{ route('student.update', $student->id) }}" method="POST">
    @csrf
    @method("PUT")
    <label>Student Name:
        <input type="text" name="name" value="{{ old('name', $student->name) }}" >
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror
    <label>Student Email:
        <input type="email" name="email" value="{{ old('email', $student->email) }}" >
    </label>
    @error('email')<span class="error">{{ $message }}</span>@enderror
    <label>Student Phone:
        <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" >
    </label>
    @error('phone')<span class="error">{{ $message }}</span>@enderror
    <label>Student Age:
        <input type="number" name="age" value="{{ old('age', $student->age) }}" >
    </label>
    @error('age')<span class="error">{{ $message }}</span>@enderror
    <button class="btn" type="submit">Update</button>
    <a class="btn btn-secondary" href="/student">Back</a>
</form>
@endsection
