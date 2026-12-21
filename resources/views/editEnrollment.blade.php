@extends('app')
@section('title', 'Edit Enrollment')
@section('content')
<h2>Edit Enrollment</h2>

<div class="form-card enrollment-form">
    <form action="{{ route('enrollment.update', $enrollment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="student_id">Student</label>
        <select id="student_id" name="student_id" class="@error('student_id') is-invalid @enderror" required>
            @foreach($students as $student)
                <option value="{{ $student->id }}" @selected(old('student_id', $enrollment->student_id) == $student->id)>
                    {{ $student->name }} — {{ $student->email }}
                </option>
            @endforeach
        </select>
        @error('student_id')<span class="error">{{ $message }}</span>@enderror

        <label for="course_id">Course</label>
        <select id="course_id" name="course_id" class="@error('course_id') is-invalid @enderror" required>
            @foreach($courses as $course)
                @php($isCurrent = $course->id === $enrollment->course_id)
                <option
                    value="{{ $course->id }}"
                    @selected(old('course_id', $enrollment->course_id) == $course->id)
                    @disabled($course->isFull() && ! $isCurrent)
                >
                    {{ $course->name }} — {{ $course->enrollments_count }}/{{ $course->capacity }}
                    {{ $course->isFull() && ! $isCurrent ? '(Full)' : '('.$course->seatsLeft().' seats left)' }}
                </option>
            @endforeach
        </select>
        @error('course_id')<span class="error">{{ $message }}</span>@enderror


        <label for="status">Status</label>
        <select id="status" name="status" class="@error('status') is-invalid @enderror" required>
            @foreach(\App\Models\Enrollment::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $enrollment->status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status')<span class="error">{{ $message }}</span>@enderror

        <button class="btn" type="submit">Update Enrollment</button>
        <a class="btn btn-secondary" href="/enrollment">Back</a>
    </form>
</div>
@endsection
