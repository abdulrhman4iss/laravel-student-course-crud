@extends('app')
@section('title', 'Add Course')
@section('content')
<h2>Add New Course</h2>
<form class="form-card" action="/course/save" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Course Name:
        <input type="text" name="name" value="{{ old('name') }}" >
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror
    <label>Course Image:
        <input type="file" name="image" accept="image/png,image/jpeg">
    </label>
    @error('image')<span class="error">{{ $message }}</span>@enderror
    <label>Course Description:
        <textarea name="description">{{ old('description') }}</textarea>
    </label>
    @error('description')<span class="error">{{ $message }}</span>@enderror
    <label>Course Capacity:
        <input type="number" name="capacity" value="{{ old('capacity') }}" >
    </label>
    @error('capacity')<span class="error">{{ $message }}</span>@enderror
    <label>Course Start Date:
        <input type="date" name="start_date" value="{{ old('start_date') }}" >
    </label>
    @error('start_date')<span class="error">{{ $message }}</span>@enderror
    <label>Course End Date:
        <input type="date" name="end_date" value="{{ old('end_date') }}" >
    </label>
    @error('end_date')<span class="error">{{ $message }}</span>@enderror
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-secondary" href="/course">Back</a>
</form>
@endsection
