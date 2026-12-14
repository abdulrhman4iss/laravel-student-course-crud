@extends('app')
@section('title', 'Edit Course')
@section('content')
<h2>Edit Course</h2>
<form class="form-card" action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method("PUT")
    <label>Course Name:
        <input type="text" name="name" value="{{ old('name', $course->name) }}" >
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror
    <label>Course Image:
        <input type="file" name="image" accept="image/png,image/jpeg">
    </label>
    @error('image')<span class="error">{{ $message }}</span>@enderror
    <label>Course Description:
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
    </label>
    @error('description')<span class="error">{{ $message }}</span>@enderror
    <label>Course Capacity:
        <input type="number" name="capacity" value="{{ old('capacity', $course->capacity) }}" >
    </label>
    @error('capacity')<span class="error">{{ $message }}</span>@enderror
    <label>Course Start Date:
        <input type="date" name="start_date" value="{{ old('start_date', $course->start_date) }}" >
    </label>
    @error('start_date')<span class="error">{{ $message }}</span>@enderror
    <label>Course End Date:
        <input type="date" name="end_date" value="{{ old('end_date', $course->end_date) }}" >
    </label>
    @error('end_date')<span class="error">{{ $message }}</span>@enderror
    <button class="btn" type="submit">Update</button>
    <a class="btn btn-secondary" href="/course">Back</a>
</form>
@endsection
