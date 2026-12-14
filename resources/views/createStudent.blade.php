@extends('app')
@section('title', 'Add Student')
@section('content')
<h2>Add New Student</h2>
<form class="form-card" action="/student/save" method="POST">
    @csrf
    <label>Student Name:
        <input type="text" name="name" value="{{ old('name') }}" >
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror
    <label>Student Email:
        <input type="email" name="email" value="{{ old('email') }}" >
    </label>
    @error('email')<span class="error">{{ $message }}</span>@enderror
    <label>Student Phone:
        <input type="text" name="phone" value="{{ old('phone') }}" >
    </label>
    @error('phone')<span class="error">{{ $message }}</span>@enderror
    <label>Student Age:
        <input type="number" name="age" value="{{ old('age') }}" >
    </label>
    @error('age')<span class="error">{{ $message }}</span>@enderror
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-secondary" href="/student">Back</a>
</form>
@endsection
