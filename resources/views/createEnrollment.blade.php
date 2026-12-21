@extends('app')
@section('title', 'Enroll Student')
@section('content')
<h2>Enroll Student in Courses</h2>

<div class="form-card enrollment-form">
    <form action="{{ route('enrollment.store') }}" method="POST">
        @csrf

        <label for="student_id">Student</label>
        <select id="student_id" name="student_id" class="@error('student_id') is-invalid @enderror" required>
            <option value="">Choose a student...</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                    {{ $student->name }} — {{ $student->email }}
                </option>
            @endforeach
        </select>
        @error('student_id')<span class="error">{{ $message }}</span>@enderror

        <label>Choose one or more courses</label>
        <div class="course-picker">
            @foreach($courses as $course)
                @php($full = $course->isFull())
                <label class="course-option {{ $full ? 'is-full' : '' }}">
                    <input
                        type="checkbox"
                        name="course_ids[]"
                        value="{{ $course->id }}"
                        @checked(in_array($course->id, old('course_ids', [])))
                        @disabled($full)
                    >
                    <span class="course-option-body">
                        <span class="course-option-title">{{ $course->name }}</span>
                        <span class="course-option-meta">
                            {{ $course->enrollments_count }} / {{ $course->capacity }} enrolled
                        </span>
                        <span class="capacity-meter" aria-hidden="true">
                            <span style="width: {{ $course->capacity > 0 ? min(100, ($course->enrollments_count / $course->capacity) * 100) : 100 }}%"></span>
                        </span>
                    </span>
                    @if($full)
                        <span class="badge badge-danger">Full</span>
                    @else
                        <span class="badge badge-active">{{ $course->seatsLeft() }} seats left</span>
                    @endif
                </label>
            @endforeach
        </div>
        @error('course_ids')<span class="error">{{ $message }}</span>@enderror
        @error('course_ids.*')<span class="error">{{ $message }}</span>@enderror


        <label for="status">Status</label>
        <select id="status" name="status" class="@error('status') is-invalid @enderror" required>
            @foreach(\App\Models\Enrollment::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status')<span class="error">{{ $message }}</span>@enderror

        <button class="btn" type="submit">Save Enrollments</button>
        <a class="btn btn-secondary" href="/enrollment">Back</a>
    </form>
</div>
@endsection
