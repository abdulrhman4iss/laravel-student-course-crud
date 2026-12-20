@extends('app')
@section('title', 'Home Page')
@section('content')
<div class="hero">
    <h1>Welcome to our Laravel Project</h1>
    <p>Manage students, courses and enrollments easily: add, edit, delete and search.</p>
    <div class="hero-actions">
        <a class="btn" href="/student">👨‍🎓 Students</a>
        <a class="btn btn-secondary" href="/course">📚 Courses</a>
        <a class="btn btn-accent" href="/enrollment">📝 Enrollments</a>
    </div>
</div>
@endsection
